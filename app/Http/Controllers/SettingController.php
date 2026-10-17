<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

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
            'company_name' => 'required|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'currency_symbol' => 'required|string|max:10',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'receipt_footer' => 'nullable|string',
        ]);

        $setting = Setting::firstOrCreate(['id' => 1]);
        $setting->update($validated);

        return redirect()->route('settings.index')->with('success', 'Configuración actualizada correctamente.');
    }
}