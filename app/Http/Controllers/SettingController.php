<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name'    => 'required|string|max:255',
            'tax_id'          => 'nullable|string|max:50',
            'phone'           => 'nullable|string|max:50',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
            'currency_symbol' => 'required|string|max:10',
            'tax_percentage'  => 'required|numeric|min:0|max:100',
            'exchange_rate'   => 'nullable|numeric|min:0',
            'receipt_footer'  => 'nullable|string',
        ]);

        $setting = Setting::firstOrCreate(['id' => 1]);

        if (isset($validated['exchange_rate']) && (float) $validated['exchange_rate'] !== (float) $setting->exchange_rate) {
            $validated['exchange_rate_updated_at'] = now();
        }

        $setting->update($validated);

        return redirect()->route('settings.index')->with('success', 'Configuración actualizada correctamente.');
    }

    /**
     * Consulta la tasa oficial BCV desde API externa (con respaldo local si no hay internet).
     */
    public function syncExchangeRate()
    {
        try {
            $response = Http::timeout(5)->get('https://ve.dolarapi.com/v1/dolares/oficial');

            if (! $response->successful()) {
                return back()->with('error', 'No se pudo conectar con el servicio de tasa BCV. Puedes ingresarla manualmente en Configuración.');
            }

            $rate = (float) ($response->json('promedio') ?? 0);

            if ($rate <= 0) {
                return back()->with('error', 'La API devolvió un valor inválido. Ingresa la tasa manualmente en Configuración.');
            }

            $setting = Setting::firstOrCreate(
                ['id' => 1],
                ['company_name' => 'Mi Negocio', 'currency_symbol' => '$', 'tax_percentage' => 16]
            );

            $setting->update([
                'exchange_rate'            => $rate,
                'exchange_rate_updated_at' => now(),
            ]);

            return back()->with('success', 'Tasa BCV actualizada: Bs. ' . number_format($rate, 2, ',', '.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Sin conexión a internet para consultar el BCV. Se mantiene la última tasa guardada.');
        }
    }
}