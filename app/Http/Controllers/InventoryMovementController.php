<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryMovementController extends Controller
{
    /**
     * Muestra el historial completo de movimientos.
     */
    public function index(Request $request)
    {
        $query = InventoryMovement::with(['product', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->input('product_id'));
        }

        $movements = $query->latest()->paginate(15)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('inventory.index', compact('movements', 'products'));
    }

    /**
     * Muestra el formulario para registrar un movimiento.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.create', compact('products'));
    }

    /**
     * Almacena un movimiento y actualiza el stock del producto.
     */
    public function store(Request $request)
    {
        $minQty = $request->input('type') === 'adjustment' ? 0 : 1;

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,adjustment',
            'quantity'   => "required|integer|min:{$minQty}",
            'reference'  => 'nullable|string|max:255',
            'notes'      => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $previousStock = $product->current_stock;
            $qty = (int) $validated['quantity'];

            if ($validated['type'] === 'in') {
                $newStock = $previousStock + $qty;
            } elseif ($validated['type'] === 'out') {
                if ($previousStock < $qty) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stock insuficiente. Stock actual disponible: {$previousStock}.",
                    ]);
                }
                $newStock = $previousStock - $qty;
            } else { // adjustment
                $newStock = $qty; // El valor ingresado pasa a ser el nuevo stock total
                $qty = $newStock - $previousStock; // Diferencia registrada en el kardex
            }

            // Actualizar stock en la tabla de productos
            $product->update(['current_stock' => $newStock]);

            // Crear el registro de movimiento
            InventoryMovement::create([
                'product_id'     => $product->id,
                'user_id'        => Auth::id(),
                'type'           => $validated['type'],
                'quantity'       => $qty,
                'previous_stock' => $previousStock,
                'new_stock'      => $newStock,
                'reference'      => $validated['reference'],
                'notes'          => $validated['notes'],
            ]);
        });

        return redirect()->route('inventory.index')->with('success', 'Movimiento de inventario registrado correctamente.');
    }
}