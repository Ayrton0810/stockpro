<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket - {{ $sale->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier', monospace;
            font-size: 10px;
            margin: 0;
            padding: 5px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 2px 0; text-align: left; }
    </style>
</head>
<body>
    @php
        $rate = (float) ($setting->exchange_rate ?? 0);
        $currency = $setting->currency_symbol ?? '$';
    @endphp

    <div class="text-center">
        <h2 style="margin: 0; font-size: 14px; text-transform: uppercase;">{{ $setting->company_name ?? 'STOCKPRO' }}</h2>
        @if(!empty($setting->tax_id))
            <p style="margin: 2px 0;">RIF/ID: {{ $setting->tax_id }}</p>
        @endif
        @if(!empty($setting->phone))
            <p style="margin: 2px 0;">Tel: {{ $setting->phone }}</p>
        @endif
        @if(!empty($setting->address))
            <p style="margin: 2px 0;">{{ $setting->address }}</p>
        @endif

        <div class="line"></div>

        <p style="margin: 2px 0; font-weight: bold;">Comprobante de Venta</p>
        <p style="margin: 2px 0;">Nº: {{ $sale->invoice_number }}</p>
        <p style="margin: 2px 0;">Fecha: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p style="margin: 2px 0;">Cajero: {{ $sale->user->name ?? 'N/A' }}</p>
    </div>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>CANT / PROD</th>
                <th class="text-right">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td colspan="2" class="bold">{{ $item->product_name }}</td>
                </tr>
                <tr>
                    <td>{{ $item->quantity }} x {{ $currency }}{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">{{ $currency }}{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="bold">TOTAL ({{ $currency }}):</td>
            <td class="text-right bold" style="font-size: 12px;">{{ $currency }}{{ number_format($sale->total, 2) }}</td>
        </tr>
        @if($rate > 0)
            <tr>
                <td>TASA BCV:</td>
                <td class="text-right">Bs. {{ number_format($rate, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">TOTAL (Bs.):</td>
                <td class="text-right bold" style="font-size: 11px;">Bs. {{ number_format($sale->total * $rate, 2, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td>PAGADO:</td>
            <td class="text-right">{{ $currency }}{{ number_format($sale->paid_amount, 2) }}</td>
        </tr>
        <tr>
            <td>CAMBIO:</td>
            <td class="text-right">{{ $currency }}{{ number_format($sale->change_amount, 2) }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center" style="margin-top: 10px;">
        <p style="margin: 2px 0;">{{ $setting->receipt_footer ?? '¡Gracias por su compra!' }}</p>
    </div>
</body>
</html>