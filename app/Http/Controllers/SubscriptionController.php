<?php

namespace App\Http\Controllers;

use App\Models\PaymentReport;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SubscriptionController extends Controller
{

    /**
     * Genera y descarga el recibo de pago en PDF para reportes aprobados.
     */
    public function downloadReceipt(PaymentReport $paymentReport)
    {
        // Verificar que el pago pertenezca al usuario autenticado (o que sea administrador)
        if ($paymentReport->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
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
        $request->validate([
            'plan'         => 'nullable|string|in:emprendedor,pro,vitalicia',
            'bank_origin'  => 'required|string|max:100',
            'reference'    => 'required|string|min:4|max:50',
            'amount'       => 'required|numeric|min:1',
            'payment_date' => 'required|date',
        ], [
            'bank_origin.required'  => 'El banco de origen es obligatorio.',
            'reference.required'    => 'Ingresa el número de referencia.',
            'reference.min'         => 'La referencia debe tener al menos 4 caracteres.',
            'amount.required'       => 'El monto pagado es obligatorio.',
            'amount.min'            => 'El monto mínimo debe ser mayor a 0.',
            'payment_date.required' => 'Selecciona la fecha del pago.',
        ]);

        PaymentReport::create([
            'user_id'      => Auth::id(),
            'plan'         => $request->plan ?? 'pro',
            'bank_origin'  => $request->bank_origin,
            'reference'    => $request->reference,
            'amount'       => $request->amount,
            'payment_date' => $request->payment_date,
            'status'       => 'pending',
        ]);

        return redirect()->back()->with('success', 'Pago reportado exitosamente. Se verificará en breve.');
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
     * Aprueba un reporte de pago, actualiza el plan y activa la suscripción del usuario.
     */
    public function approve(PaymentReport $paymentReport)
{
    if ($paymentReport->status !== 'pending') {
        return redirect()->back()->with('warning', 'Este reporte ya fue procesado.');
    }

    $user = $paymentReport->user;

    if (!$user) {
        return redirect()->back()->with('warning', 'No se encontró el usuario asociado a este pago.');
    }

    // Determinar el plan según el monto del pago de forma infalible
    $amount = (float) $paymentReport->amount;

    if ($amount >= 99.00) {
        $selectedPlan = 'vitalicia';
    } elseif ($amount >= 25.00) {
        $selectedPlan = 'pro';
    } else {
        $selectedPlan = 'emprendedor';
    }

    // Calcular fecha de vencimiento según el plan
    if (in_array($selectedPlan, ['vitalicia', 'lifetime'])) {
        $newEndsAt = now()->addYears(100);
    } else {
        $endsAt = $user->subscription_ends_at ? Carbon::parse($user->subscription_ends_at) : null;
        $baseDate = ($user->subscription_status === 'active' && $endsAt && $endsAt->isFuture())
            ? $endsAt
            : now();

        $newEndsAt = $baseDate->copy()->addDays(30);
    }

    // Actualizar estado y plan del usuario directamente en la BD
    $user->update([
        'subscription_status' => 'active',
        'subscription_plan'   => $selectedPlan,
        'subscription_ends_at' => $newEndsAt,
    ]);

    // Actualizar reporte de pago
    $paymentReport->update([
        'status' => 'approved',
    ]);

    return redirect()->back()->with('success', "Pago de {$user->name} aprobado. Plan [".strtoupper($selectedPlan)."] activo hasta " . $newEndsAt->format('d/m/Y') . ".");
}

    /**
     * Rechaza un reporte de pago.
     */
    public function reject(Request $request, PaymentReport $paymentReport)
    {
        if ($paymentReport->status !== 'pending') {
            return redirect()->back()->with('warning', 'Este reporte ya fue procesado.');
        }

        $paymentReport->update([
            'status' => 'rejected',
            'notes'  => $request->input('notes', 'Pago no verificado en cuenta bancaria.'),
        ]);

        return redirect()->back()->with('warning', 'El reporte de pago ha sido rechazado.');
    }
}