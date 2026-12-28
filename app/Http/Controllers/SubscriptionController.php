<?php

namespace App\Http\Controllers;

use App\Models\PaymentReport;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{

    /**
     * Genera y descarga el recibo de pago en PDF para reportes aprobados.
     */
    public function downloadReceipt(PaymentReport $paymentReport)
    {
        // Verificar que el pago pertenezca al usuario autenticado (o que sea superadmin)
        if ($paymentReport->user_id !== Auth::id() && ! Auth::user()->isSuperadmin()) {
            abort(403, 'No tienes permiso para ver este recibo.');
        }

        // Solo se permite descargar comprobantes de pagos aprobados
        if ($paymentReport->status !== 'approved') {
            return redirect()->back()->with('warning', 'Solo se pueden descargar comprobantes de pagos aprobados.');
        }

        $paymentReport->load('user');

        $pdf = Pdf::loadView('reports.subscription-receipt', [
            'report' => $paymentReport,
            'user'   => $paymentReport->user,
        ]);

        return $pdf->download("Comprobante_Pago_StockPro_{$paymentReport->reference}.pdf");
    }

    /**
     * Muestra la vista con los datos bancarios, formulario y el historial del usuario.
     */
    public function renew()
    {
        $reports = PaymentReport::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('subscription.renew', compact('reports'));
    }

    /**
     * Procesa y guarda el reporte de pago enviándolo a estado 'pending'.
     */
    public function report(Request $request)
    {
        $plans = array_keys(config('plans.plans'));

        $request->validate([
            'plan'         => ['required', 'string', Rule::in($plans)],
            'bank_origin'  => ['required', 'string', 'max:100'],
            // No se permite reutilizar una referencia que ya está pendiente o aprobada.
            'reference'    => [
                'required', 'string', 'min:4', 'max:50',
                Rule::unique('payment_reports', 'reference')->where(fn ($q) => $q->where('status', '!=', 'rejected')),
            ],
            'amount'       => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'plan.required'         => 'Selecciona el plan que estás pagando.',
            'plan.in'               => 'El plan seleccionado no es válido.',
            'bank_origin.required'  => 'El banco de origen es obligatorio.',
            'reference.required'    => 'Ingresa el número de referencia.',
            'reference.min'         => 'La referencia debe tener al menos 4 caracteres.',
            'reference.unique'      => 'Esa referencia ya fue reportada. Si crees que es un error, contacta a soporte.',
            'amount.required'       => 'El monto pagado es obligatorio.',
            'amount.min'            => 'El monto mínimo debe ser mayor a 0.',
            'payment_date.required' => 'Selecciona la fecha del pago.',
            'payment_date.before_or_equal' => 'La fecha del pago no puede ser futura.',
        ]);

        // Validación opcional del monto contra el precio del plan (ver config/plans.php).
        if (config('plans.validate_amount')) {
            $price = (float) config('plans.plans.' . $request->plan . '.price');

            if ((float) $request->amount < $price) {
                return back()->withInput()->withErrors([
                    'amount' => 'El monto es menor al precio del plan seleccionado ($' . number_format($price, 2) . ').',
                ]);
            }
        }

        PaymentReport::create([
            'user_id'      => Auth::id(),
            'plan'         => $request->plan,
            'bank_origin'  => $request->bank_origin,
            'reference'    => $request->reference,
            'amount'       => $request->amount,
            'payment_date' => $request->payment_date,
            'status'       => 'pending',
        ]);

        return redirect()->back()->with(
            'success',
            'Pago reportado exitosamente. Tu cuenta y cajeros tienen un periodo de gracia de 48 horas mientras verificamos la referencia.'
        );
    }

    /**
     * Muestra el panel de administración con los reportes de pago.
     */
    public function adminIndex()
    {
        $pendingReports = PaymentReport::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        $processedReports = PaymentReport::with('user')
            ->whereIn('status', ['approved', 'rejected'])
            ->orderBy('updated_at', 'desc')
            ->take(20)
            ->get();

        return view('admin.payments.index', compact('pendingReports', 'processedReports'));
    }

    /**
     * Aprueba un reporte de pago: activa la suscripción con el plan que el cliente solicitó.
     */
    public function approve(PaymentReport $paymentReport)
    {
        $result = DB::transaction(function () use ($paymentReport) {
            // Bloqueamos el reporte para evitar una doble aprobación simultánea.
            $report = PaymentReport::lockForUpdate()->findOrFail($paymentReport->id);

            if ($report->status !== 'pending') {
                return ['warning', 'Este reporte ya fue procesado.'];
            }

            $user = $report->user;

            if (! $user) {
                return ['warning', 'No se encontró el usuario asociado a este pago.'];
            }

            $planKey = array_key_exists($report->plan, config('plans.plans')) ? $report->plan : config('plans.default');
            $days    = config('plans.plans.' . $planKey . '.period_days');

            if ($days === null) {
                // Licencia vitalicia: sin vencimiento práctico.
                $newEndsAt = now()->addYears(100);
            } else {
                // Si ya tiene días vigentes, se suman a partir de su vencimiento actual.
                $currentEnd = $user->subscription_ends_at;
                $baseDate   = ($user->subscription_status === 'active' && $currentEnd && $currentEnd->isFuture())
                    ? $currentEnd
                    : now();

                $newEndsAt = $baseDate->copy()->addDays($days);
            }

            $user->forceFill([
                'subscription_status'  => 'active',
                'subscription_plan'    => $planKey,
                'subscription_ends_at' => $newEndsAt,
            ])->save();

            $report->update([
                'status'       => 'approved',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);

            $planName = config('plans.plans.' . $planKey . '.name');

            return ['success', "Pago de {$user->name} aprobado. Plan [" . strtoupper($planName) . "] activo hasta " . $newEndsAt->format('d/m/Y') . "."];
        });

        return redirect()->back()->with($result[0], $result[1]);
    }

    /**
     * Rechaza un reporte de pago.
     */
    public function reject(Request $request, PaymentReport $paymentReport)
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $rejected = DB::transaction(function () use ($request, $paymentReport) {
            $report = PaymentReport::lockForUpdate()->findOrFail($paymentReport->id);

            if ($report->status !== 'pending') {
                return false;
            }

            $report->update([
                'status'       => 'rejected',
                'notes'        => $request->input('notes', 'Pago no verificado en cuenta bancaria.'),
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);

            return true;
        });

        if (! $rejected) {
            return redirect()->back()->with('warning', 'Este reporte ya fue procesado.');
        }

        return redirect()->back()->with('warning', 'El reporte de pago ha sido rechazado.');
    }
}
