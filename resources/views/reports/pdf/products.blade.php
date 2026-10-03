<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Productos - StockPro</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h2 { text-align: center; margin-bottom: 5px; }
        .meta { text-align: center; font-size: 10px; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #4f46e5; color: white; font-size: 11px; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .badge-danger { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Reporte General de Inventario - StockPro</h2>
    <p class="meta">Generado el {{ now()->format('d/m/Y H:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>P. Costo</th>
                <th>P. Venta</th>
                <th>Stock</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td>${{ number_format($product->cost_price, 2) }}</td>
                    <td>${{ number_format($product->sale_price, 2) }}</td>
                    <td>{{ $product->current_stock }}</td>
                    <td>
                        @if($product->current_stock <= $product->min_stock)
                            <span class="badge-danger">Bajo Stock</span>
                        @else
                            OK
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>