<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago #{{ $report->reference }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 13px;
        }
        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }
        .title {
            float: right;
            text-align: right;
        }
        .title h2 {
            margin: 0;
            color: #1e293b;
            font-size: 18px;
        }
        .title p {
            margin: 3px 0 0;
            color: #64748b;
        }
        .clear {
            clear: both;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 25px;
        }
        .info-grid td {
            vertical-align: top;
            width: 50%;
        }
        .box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin-right: 10px;
        }
        .table-details {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table-details th {
            background-color: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 10px;
            font-size: 11px;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
        }
        .table-details td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8fafc;
        }
        /* Estilos compatibles con DomPDF para el badge de estado */
        .status-badge {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 2px 8px;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">
            <h2>RECIBO DE PAGO</h2>
            <p>Ref: <strong>{{ $report->reference }}</strong></p>
            <p>Fecha de Emisión: {{ now()->format('d/m/Y') }}</p>
        </div>
        <div class="logo">
            StockPro <span style="font-size: 12px; color: #64748b; font-weight: normal;">| Gestión & POS</span>
        </div>
        <div class="clear"></div>
    </div>

    <table class="info-grid">
        <tr>
            <td>
                <div class="box">
                    <strong style="color: #475569; font-size: 11px; text-transform: uppercase;">Cliente / Usuario:</strong><br>
                    <strong style="font-size: 14px; color: #0f172a;">{{ $user->name }}</strong><br>
                    <span>Email: {{ $user->email }}</span>
                </div>
            </td>
            <td>
                <div class="box">
                    <strong style="color: #475569; font-size: 11px; text-transform: uppercase;">Detalles del Procesamiento:</strong><br>
                    
                    <!-- Tabla auxiliar interna para mantener la alineación precisa en DomPDF -->
                    <table style="width: 100%; border-collapse: collapse; margin-top: 4px; margin-bottom: 4px;">
                        <tr>
                            <td style="padding: 0; width: 50px; vertical-align: middle; font-size: 13px; color: #333;">
                                Estado:
                            </td>
                            <td style="padding: 0; vertical-align: middle;">
                                <span class="status-badge">PAGO APROBADO</span>
                            </td>
                        </tr>
                    </table>

                    <span>Fecha Procesado: {{ $report->updated_at ? $report->updated_at->format('d/m/Y H:i') : '-' }}</span>
                </div>
            </td>
        </tr>
    </table>

    <table class="table-details">
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Banco Origen</th>
                <th>Fecha de Pago</th>
                <th style="text-align: right;">Monto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Renovación de Suscripción Mensual (30 Días de Acceso)</td>
                <td>{{ strtoupper($report->bank_origin) }}</td>
                <td>{{ \Carbon\Carbon::parse($report->payment_date)->format('d/m/Y') }}</td>
                <td style="text-align: right;">${{ number_format($report->amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">TOTAL PAGADO:</td>
                <td style="text-align: right; color: #15803d; font-size: 15px;">${{ number_format($report->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Gracias por formar parte de <strong>StockPro</strong>. Este documento sirve como comprobante oficial de pago para su suscripción.</p>
        <p>Soporte Técnico & Consultas: soporte@stockpro.com</p>
    </div>

</body>
</html>