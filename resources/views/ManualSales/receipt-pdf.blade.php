<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo - {{ $receipt->serie ?? 'SIN' }}-{{ $receipt->number ?? 'SERIE' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .company-info {
            float: left;
            width: 60%;
        }
        .receipt-info {
            float: right;
            width: 35%;
            text-align: right;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .company-details {
            color: #666;
            font-size: 11px;
        }
        .receipt-number {
            font-size: 16px;
            font-weight: bold;
            color: #d32f2f;
            margin-bottom: 10px;
        }
        .receipt-type {
            background-color: #f5f5f5;
            padding: 8px;
            border: 1px solid #ddd;
            font-weight: bold;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .customer-section {
            background-color: #f9f9f9;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .customer-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .customer-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .customer-detail {
            margin-bottom: 5px;
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .products-table th,
        .products-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .products-table th {
            background-color: #2196f3;
            color: white;
            font-weight: bold;
        }
        .products-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals-section {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .totals-table .total-row {
            font-weight: bold;
            font-size: 14px;
            background-color: #f5f5f5;
        }
        .additional-info {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-active {
            background-color: #4caf50;
            color: white;
        }
        .status-cancelled {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header clearfix">
        <div class="company-info">
            <div class="company-name">VOCES SERVICIOS GENERALES DE COMUNICACIONES E.I.R.L.</div>
            <div class="company-details">
                <strong>RUC:</strong> 20606084391<br>
                <strong>Dirección:</strong> JR. PEDRO DE URZUA NRO 410, TARAPOTO, SAN MARTIN, SAN MARTIN<br>
                <strong>Teléfono:</strong> 999 340 421<br>
            </div>
        </div>
        <div class="receipt-info">
            <div class="receipt-type">{{ $receipt->receipt_type ?? 'Sin recibo' }}</div>
            <div class="receipt-number">
                {{ $receipt->serie ?? 'SIN' }}-{{ $receipt->number ?? 'SERIE' }}
            </div>
            <div>
                <strong>Fecha:</strong> {{ $expense->date }}<br>
                <strong>Estado:</strong> 
                <span class="status-badge {{ $expense->receipts->creditNote ? 'status-cancelled' : 'status-active' }}">
                    {{ $expense->receipts->creditNote ? 'Anulado' : 'Activo' }}
                </span>
            </div>
        </div>
    </div>

    <div class="customer-section">
        <div class="customer-title">Información del Cliente</div>
        <div class="customer-info">
            <div>
                <div class="customer-detail"><strong>Cliente:</strong> {{ $customer->name ?? 'Sin cliente' }}</div>
                <div class="customer-detail"><strong>Documento:</strong> {{ $customer->dni ?? 'N/A' }}</div>
            </div>
            <div>
                <div class="customer-detail"><strong>Método de Pago:</strong> {{ $receipt->payment_type }}</div>
                <div class="customer-detail"><strong>Tipo:</strong> {{ $expense->expense_type }}</div>
            </div>
        </div>
    </div>

    <table class="products-table">
        <thead>
            <tr>
                <th style="width: 50%;">Descripción del Producto</th>
                <th style="width: 15%;" class="text-center">Cantidad</th>
                <th style="width: 15%;" class="text-right">Precio Unitario</th>
                <th style="width: 20%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->detail }}</td>
                <td class="text-center">{{ $product->amount }}</td>
                <td class="text-right">S/ {{ number_format($product->unit_price, 2) }}</td>
                <td class="text-right">S/ {{ number_format($product->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="clearfix">
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">S/ {{ number_format($receipt->subtotal ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>IGV (18%):</td>
                    <td class="text-right">S/ {{ number_format($receipt->igv ?? 0, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL:</td>
                    <td class="text-right">S/ {{ number_format($receipt->total, 2) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="additional-info">
        <h4>Información Adicional</h4>
        <div class="info-row">
            <span><strong>Descripción:</strong></span>
            <span>{{ $expense->description ?? 'Sin descripción' }}</span>
        </div>
        <div class="info-row">
            <span><strong>Fecha de Emisión:</strong></span>
            <span>{{ $expense->date }}</span>
        </div>
        <div class="info-row">
            <span><strong>Total de Productos:</strong></span>
            <span>{{ $products->count() }} productos</span>
        </div>
    </div>

    <div class="footer">
        <p>Documento generado el {{ date('d/m/Y H:i:s') }}</p>
        <p>Este es un documento generado automáticamente por el sistema</p>
    </div>
</body>
</html>
