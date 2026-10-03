<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function renew()
    {
        return view('subscription.renew');
    }

    public function report(Request $request)
    {
        $request->validate([
            'bank_origin' => 'required|string',
            'reference' => 'required|string|min:4',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        // Guardar el reporte o notificar al admin
        return redirect()->back()->with('success', 'Pago reportado exitosamente. Se verificará en breve.');
    }
}