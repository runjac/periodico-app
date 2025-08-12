<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Compra de Productos</title>
    <style>
        * {
            margin: 5px;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background-color: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            border-bottom: 3px solid #20c997;
            background-color: #f8f9fa;
        }
        
        .header h1 {
            color: #20c997;
            font-size: 24px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .header p {
            color: #6c757d;
            font-size: 14px;
        }
        
        .info-section {
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #20c997;
        }
        
        .info-section h3 {
            color: #20c997;
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .expense-section {
            margin-bottom: 30px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            page-break-inside: avoid;
        }
        
        .expense-header {
            background-color: #20c997;
            color: white;
            padding: 15px;
            font-weight: bold;
        }
        
        .expense-info {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        
        .expense-info .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .expense-info .label {
            font-weight: bold;
            color: #495057;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        
        .products-table th {
            background-color: #e9ecef;
            color: #495057;
            font-weight: bold;
            padding: 12px 8px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            font-size: 11px;
        }
        
        .products-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
        }
        
        .products-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .product-name {
            font-weight: bold;
            color: #495057;
        }
        
        .product-code {
            font-size: 10px;
            color: #6c757d;
            margin-top: 2px;
        }
        
        .quantity-badge {
            background-color: #20c997;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .price {
            font-weight: bold;
            text-align: right;
        }
        
        .total-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-top: 2px solid #20c997;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .total-final {
            font-size: 16px;
            font-weight: bold;
            color: #20c997;
            border-top: 1px solid #dee2e6;
            padding-top: 8px;
            margin-top: 8px;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #6c757d;
            font-size: 10px;
            border-top: 1px solid #dee2e6;
            padding-top: 15px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }
        
        .summary-stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
        
        .stat-box {
            text-align: center;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            flex: 1;
            margin: 0 5px;
        }
        
        .stat-number {
            font-size: 18px;
            font-weight: bold;
            color: #20c997;
        }
        
        .stat-label {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE COMPRA DE PRODUCTOS</h1>
        <p>Generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>

    @if($expenses->count() > 0)
        <div class="summary-stats">
            <div class="stat-box">
                <div class="stat-number">{{ $expenses->count() }}</div>
                <div class="stat-label">Total Recibos</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">{{ $expenses->sum(function($e) { return $e->receipts->purchasedProducts->count(); }) }}</div>
                <div class="stat-label">Total Productos</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">S/ {{ number_format($expenses->sum(function($e) { return $e->receipts->total; }), 2) }}</div>
                <div class="stat-label">Total Gastado</div>
            </div>
        </div>

        @foreach($expenses as $expense)
            <div class="expense-section">
                <div class="expense-header">
                    {{ $expense->receipts->receipt_type }} #{{ $expense->receipts->number ?? 'Sin número' }} - {{ $expense->date }}
                </div>
                
                <div class="expense-info">
                    <div class="row">
                        <span class="label">Proveedor:</span>
                        <span>{{ $expense->receipts->suppliers->razon_social ?? 'Sin proveedor' }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Método de Pago:</span>
                        <span>{{ $expense->receipts->payment_type }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Tipo:</span>
                        <span>{{ $expense->expense_type }}</span>
                    </div>
                    @if($expense->description)
                    <div class="row">
                        <span class="label">Descripción:</span>
                        <span>{{ $expense->description }}</span>
                    </div>
                    @endif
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
                                        <div class="product-name">{{ $product->product ? $product->product->name : 'Producto eliminado' }}</div>
                                        <div class="product-code">ID: {{ $product->product ? $product->product->code : '-' }}</div>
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

        <div class="info-section">
            <h3>Resumen General</h3>
            <div class="row">
                <span class="label">Período:</span>
                <span>{{ $expenses->min('date') }} al {{ $expenses->max('date') }}</span>
            </div>
            <div class="row">
                <span class="label">Total de Recibos:</span>
                <span>{{ $expenses->count() }}</span>
            </div>
            <div class="row">
                <span class="label">Total de Productos Comprados:</span>
                <span>{{ $expenses->sum(function($e) { return $e->receipts->purchasedProducts->sum('quantity'); }) }} unidades</span>
            </div>
            <div class="row">
                <span class="label">Monto Total Gastado:</span>
                <span><strong>S/ {{ number_format($expenses->sum(function($e) { return $e->receipts->total; }), 2) }}</strong></span>
            </div>
        </div>
    @else
        <div class="no-data">
            <h3>No hay datos para mostrar</h3>
            <p>No se encontraron recibos de compra de productos en el período seleccionado.</p>
        </div>
    @endif

    <div class="footer">
        <p>Reporte generado automáticamente el {{ date('d/m/Y') }} a las {{ date('H:i:s') }}</p>
        <p>Sistema de Gestión - Compra de Productos</p>
    </div>
</body>
</html>
