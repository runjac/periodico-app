
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lista de Compra de Productos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #222;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            padding: 18px 0 8px 0;
        }
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 2px;
        }
        .header p {
            font-size: 11px;
            color: #222;
            margin-bottom: 0;
        }
        .divider {
            border-top: 1.5px solid #007bff;
            margin: 12px 0 16px 0;
        }
        .info-section {
            max-width: 600px;
            margin: 0 auto 12px auto;
            background: #f7fafd;
            border-radius: 6px;
            border: 1px solid #e3e3e3;
            padding: 10px 16px;
        }
        .info-section h3 {
            color: #007bff;
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .info-table td {
            font-size: 13px;
            padding: 4px 6px;
            border-bottom: 1px solid #e3e3e3;
        }
        .info-table .label {
            font-weight: bold;
            color: #007bff;
            width: 40%;
        }
        .expense-section {
            max-width: 600px;
            margin: 0 auto 12px auto;
            border-radius: 6px;
            background: #fff;
            border: 1px solid #e3e3e3;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .expense-header {
            background: #007bff;
            color: #fff;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 13px;
        }
        .expense-info {
            padding: 6px 12px;
            background-color: #f7fafd;
            border-bottom: 1px solid #e3e3e3;
        }
        .expense-info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .expense-info-table td {
            font-size: 13px;
            padding: 3px 6px;
            border-bottom: 1px solid #e3e3e3;
        }
        .expense-info-table .label {
            font-weight: bold;
            color: #007bff;
            width: 40%;
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .products-table th {
            background: #007bff;
            color: #fff;
            font-weight: bold;
            padding: 7px 4px;
            text-align: left;
            border-bottom: 1.5px solid #007bff;
            font-size: 13px;
        }
        .products-table td {
            padding: 5px 4px;
            border-bottom: 1px solid #e3e3e3;
            vertical-align: top;
            background-color: #fff;
            font-size: 13px;
        }
        .products-table tr:nth-child(even) td {
            background-color: #f7fafd;
        }
        .product-name {
            font-weight: bold;
            color: #222;
        }
        .product-code {
            font-size: 11px;
            color: #6c757d;
            margin-top: 2px;
        }
        .quantity-badge {
            background: #007bff;
            color: #fff;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
        }
        .price {
            font-weight: bold;
            text-align: right;
            color: #222;
        }
        .total-section {
            background: #f7fafd;
            padding: 7px 12px;
            border-top: 1.5px solid #007bff;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .total-final {
            font-size: 15px;
            font-weight: bold;
            color: #007bff;
            border-top: 1px solid #e3e3e3;
            padding-top: 7px;
            margin-top: 7px;
        }
        .footer {
            margin: 18px 0 0 0;
            text-align: center;
            color: #6c757d;
            font-size: 11px;
            border-top: 1px solid #e3e3e3;
            padding-top: 10px;
        }
        .no-data {
            text-align: center;
            padding: 30px 0;
            color: #6c757d;
            font-style: italic;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(25,118,210,0.07);
            margin: 18px auto;
            max-width: 600px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Compra de Productos</h1>
        <p>Fecha de generación: {{ date('d/m/Y H:i:s') }}</p>
        <div class="divider"></div>
    </div>

    @if($expenses->count() > 0)
        <div class="info-section">
            <h3>Resumen General</h3>
            <table class="info-table">
                <tr>
                    <td class="label">Período:</td>
                    <td>{{ $expenses->min('date') }} al {{ $expenses->max('date') }}</td>
                </tr>
                <tr>
                    <td class="label">Total de Recibos:</td>
                    <td>{{ $expenses->count() }}</td>
                </tr>
                <tr>
                    <td class="label">Total de Productos Comprados:</td>
                    <td>{{ $expenses->sum(function($e) { return $e->receipts->purchasedProducts->sum('quantity'); }) }} unidades</td>
                </tr>
                <tr>
                    <td class="label">Monto Total Gastado:</td>
                    <td><strong>S/ {{ number_format($expenses->sum(function($e) { return $e->receipts->total; }), 2) }}</strong></td>
                </tr>
            </table>
        </div>

        @foreach($expenses as $expense)
            <div class="expense-section">
                <div class="expense-header">
                    {{ $expense->receipts->receipt_type }} #{{ $expense->receipts->number ?? 'Sin número' }} - {{ $expense->date }}
                </div>
                <div class="expense-info">
                    <table class="expense-info-table">
                        <tr>
                            <td class="label">Proveedor:</td>
                            <td>{{ $expense->receipts->suppliers->razon_social ?? 'Sin proveedor' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Método de Pago:</td>
                            <td>{{ $expense->receipts->payment_type }}</td>
                        </tr>
                        <tr>
                            <td class="label">Tipo:</td>
                            <td>{{ $expense->expense_type }}</td>
                        </tr>
                        @if($expense->description)
                        <tr>
                            <td class="label">Descripción:</td>
                            <td>{{ $expense->description }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
                @if($expense->receipts->purchasedProducts->count() > 0)
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th style="width: 40%">Producto</th>
                                <th style="width: 15%">Cantidad</th>
                                <th style="width: 15%">P. Unitario</th>
                                <th style="width: 15%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expense->receipts->purchasedProducts as $product)
                                <tr>
                                    <td>
                                        <span class="product-name">{{ $product->product ? $product->product->name : 'Producto eliminado' }}</span>
                                        <span class="product-code">ID: {{ $product->product ? $product->product->code : '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="quantity-badge">{{ $product->quantity }} u</span>
                                    </td>
                                    <td class="price">S/ {{ number_format($product->unit_price, 2) }}</td>
                                    <td class="price">S/ {{ number_format($product->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                <div class="total-section">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>S/ {{ number_format($expense->receipts->subtotal, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span>IGV ({{ $expense->receipts->subtotal > 0 ? number_format(($expense->receipts->igv / $expense->receipts->subtotal) * 100, 1) : '0.0' }}%):</span>
                        <span>S/ {{ number_format($expense->receipts->igv, 2) }}</span>
                    </div>
                    <div class="total-row total-final">
                        <span>TOTAL:</span>
                        <span>S/ {{ number_format($expense->receipts->total, 2) }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="no-data">
            <h3>No hay datos para mostrar</h3>
            <p>No se encontraron recibos de compra de productos en el período seleccionado.</p>
        </div>
    @endif
    <div class="footer">
        <p>Este reporte fue generado automáticamente el {{ date('d/m/Y') }} a las {{ date('H:i:s') }}.</p>
        <p>Sistema de Gestión - Compra de Productos</p>
    </div>
</body>
</html>
