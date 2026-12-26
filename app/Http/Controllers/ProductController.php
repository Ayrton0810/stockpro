<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with(['category', 'suppliers']);

        // Filtro por término de búsqueda (Nombre o SKU)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filtro por Categoría
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Filtro por Estado de Stock (Stock Bajo / Crítico)
        if ($request->input('filter') === 'low_stock') {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        }

        // Paginación manteniendo los parámetros de búsqueda en la URL
        $products = $query->latest()->paginate(10)->withQueryString();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price'  => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'attr_keys'   => 'nullable|array',
            'attr_values' => 'nullable|array',
        ]);

        // Procesar atributos dinámicos (JSON)
        $attributes = [];
        if ($request->has('attr_keys') && $request->has('attr_values')) {
            foreach ($request->attr_keys as $index => $key) {
                if (!empty($key) && isset($request->attr_values[$index])) {
                    $attributes[trim($key)] = trim($request->attr_values[$index]);
                }
            }
        }

        $product = Product::create([
            'name'          => $validated['name'],
            'sku'           => $validated['sku'],
            'category_id'   => $validated['category_id'],
            'sale_price'    => $validated['price'],
            'cost_price'    => $validated['cost_price'],
            'current_stock' => $validated['stock'],
            'min_stock'     => 5,
            'unit_type'     => 'unit',
            'is_active'     => true,
            'description'   => $validated['description'] ?? null,
            'attributes'    => $attributes,
        ]);

        // Asociar proveedor en tabla pivote
        if (!empty($validated['supplier_id'])) {
            $product->suppliers()->attach($validated['supplier_id'], [
                'last_cost_price' => $validated['cost_price']
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Producto registrado correctamente.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        $product->load('suppliers');

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price'  => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'attr_keys'   => 'nullable|array',
            'attr_values' => 'nullable|array',
        ]);

        $attributes = [];
        if ($request->has('attr_keys') && $request->has('attr_values')) {
            foreach ($request->attr_keys as $index => $key) {
                if (!empty($key) && isset($request->attr_values[$index])) {
                    $attributes[trim($key)] = trim($request->attr_values[$index]);
                }
            }
        }

        $product->update([
            'name'          => $validated['name'],
            'sku'           => $validated['sku'],
            'category_id'   => $validated['category_id'],
            'sale_price'    => $validated['price'],
            'cost_price'    => $validated['cost_price'],
            'current_stock' => $validated['stock'],
            'description'   => $validated['description'] ?? null,
            'attributes'    => $attributes,
        ]);

        if (!empty($validated['supplier_id'])) {
            $product->suppliers()->sync([$validated['supplier_id'] => ['last_cost_price' => $validated['cost_price']]]);
        } else {
            $product->suppliers()->detach();
        }

        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $hasSales = \App\Models\SaleItem::where('product_id', $product->id)->exists();
        $hasMovements = \App\Models\InventoryMovement::where('product_id', $product->id)->exists();

        if ($hasSales || $hasMovements) {
            return redirect()->route('products.index')->with(
                'error',
                "No se puede eliminar '{$product->name}' porque ya tiene historial de ventas o movimientos de inventario."
            );
        }

        $product->suppliers()->detach();
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente.');
    }
}