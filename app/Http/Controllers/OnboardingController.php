<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    public function index()
    {
        if (auth()->user()->onboarding_completed) {
            return redirect()->route('dashboard');
        }

        return view('onboarding.wizard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'product_name'  => 'required|string|max:255',
            'product_price' => 'required|numeric|min:0',
            'product_stock' => 'required|integer|min:0',
        ]);

        $user = auth()->user();

        // Evita duplicar el producto inicial si el formulario se reenvía.
        if ($user->onboarding_completed) {
            return redirect()->route('dashboard');
        }

        // 1. Guardar o actualizar el nombre de la empresa/tienda
        if ($request->filled('business_name')) {
            Setting::updateOrCreate(
                ['id' => 1],
                ['company_name' => $request->business_name]
            );
        }

        // 2. Obtener la primera categoría existente o crear 'General' con su 'slug'
        $category = Category::first();

        if (!$category) {
            $category = Category::create([
                'name'        => 'General',
                'slug'        => Str::slug('General'),
                'description' => 'Categoría por defecto del Onboarding',
            ]);
        }

        // 3. Crear el primer producto
        Product::create([
            'category_id'   => $category->id,
            'sku'           => 'SKU-' . strtoupper(Str::random(6)),
            'name'          => $request->product_name,
            'unit_type'     => 'unit',
            'cost_price'    => $request->product_price * 0.7,
            'sale_price'    => $request->product_price,
            'current_stock' => $request->product_stock,
            'min_stock'     => 5,
            'is_active'     => true,
        ]);

        // 4. Marcar onboarding como completado
        $user->forceFill(['onboarding_completed' => true])->save();

        return redirect()->route('dashboard')->with('success', '¡Bienvenido a StockPro! La tienda y tu primer producto se han registrado correctamente.');
    }
}