<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Setting;
class PosController extends Controller
{
    /**
     * Muestra la interfaz principal del Punto de Venta.
     */
    public function index()
    {
        $products = Product::where('is_active', true)
            ->where('current_stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('products'));
    }

    /**
     * Procesa y registra la venta, descuenta el stock y genera movimientos de inventario.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,card,transfer,other',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $sale = DB::transaction(function () use ($request) {
                // 1. Agrupar líneas repetidas del mismo producto (evita vender más stock del disponible
                //    cuando el carrito trae el mismo producto en dos líneas) y bloquear en orden por id.
                $quantities = collect($request->items)
                    ->groupBy('product_id')
                    ->map(fn ($lines) => (int) $lines->sum('quantity'))
                    ->sortKeys();

                $subtotal = 0;
                $itemsToCreate = [];

                // 2. Validar stock y preparar ítems
                foreach ($quantities as $productId => $quantity) {
                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if (! $product->is_active) {
                        throw new \Exception("El producto '{$product->name}' no está disponible para la venta.");
                    }

                    if ($product->current_stock < $quantity) {
                        throw new \Exception("Stock insuficiente para '{$product->name}'. Disponible: {$product->current_stock}");
                    }

                    $itemSubtotal = $product->sale_price * $quantity;
                    $subtotal += $itemSubtotal;

                    $itemsToCreate[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'unit_price' => $product->sale_price,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                $tax = 0; // Se puede ajustar impuesto en caso de aplicarlo
                $total = $subtotal + $tax;

                if ($request->paid_amount < $total) {
                    throw new \Exception("El monto pagado ($" . number_format($request->paid_amount, 2) . ") es menor al total ($" . number_format($total, 2) . ").");
                }

                $changeAmount = $request->paid_amount - $total;

                // 3. Crear cabecera de Venta.
                // El correlativo se deriva del id autoincremental (único y sin condiciones de carrera):
                // primero se guarda con un número temporal y enseguida se fija el definitivo.
                $sale = Sale::create([
                    'invoice_number' => 'TMP-' . Str::uuid(),
                    'user_id' => Auth::id(),
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $total,
                    'payment_method' => $request->payment_method,
                    'paid_amount' => $request->paid_amount,
                    'change_amount' => $changeAmount,
                    'notes' => $request->notes,
                ]);

                $sale->update([
                    'invoice_number' => 'V-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT),
                ]);

                // 4. Registrar ítems y descontar inventario
                foreach ($itemsToCreate as $item) {
                    $product = $item['product'];
                    $previousStock = $product->current_stock;
                    $newStock = $previousStock - $item['quantity'];

                    // Guardar ítem de venta
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Actualizar stock del producto
                    $product->update(['current_stock' => $newStock]);

                    // Registrar en la auditoría de movimientos
                    InventoryMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'out',
                        'quantity' => $item['quantity'],
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                        'reference' => "Venta " . $sale->invoice_number,
                        'notes' => 'Venta registrada desde el módulo POS',
                    ]);
                }

                return $sale;
            });

            return response()->json([
                'success' => true,
                'message' => 'Venta completada con éxito',
                'sale_id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Imprime/Descarga el Ticket o Recibo de Venta en PDF.
     */
   public function receipt($id)
    {
        $sale = Sale::with(['user', 'details.product'])->findOrFail($id);

        if (Auth::user()->isCashier() && $sale->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este comprobante.');
        }

        $setting = Setting::first();

        $pdf = Pdf::loadView('pos.receipt', compact('sale', 'setting'));
        return $pdf->stream("ticket_venta_{$sale->id}.pdf");
    }
}
