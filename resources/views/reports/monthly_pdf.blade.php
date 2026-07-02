<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Ejecutivo de Ventas Mensuales</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            margin: 30px;
            font-size: 13px;
            line-height: 1.5;
        }
        .header-container {
            border-bottom: 3px solid #1a365d;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a365d;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #4a5568;
            margin: 5px 0 0 0;
        }
        .meta-table {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 30px;
        }
        .meta-table td {
            border: none;
            padding: 2px 0;
            color: #718096;
        }
        .meta-table td.text-right {
            text-align: right;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th {
            background-color: #2d3748;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            border: 1px solid #2d3748;
            padding: 10px;
            text-align: left;
        }
        table.data-table td {
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f7fafc;
        }
        .align-right {
            text-align: right !important;
        }
        .align-center {
            text-align: center !important;
        }
        .totals-row {
            background-color: #edf2f7 !important;
            font-weight: bold;
            border-top: 2px solid #2d3748;
            border-bottom: 2px solid #2d3748;
        }
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #a0aec0;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
        /* Paginación DomPDF */
        .page-number:after {
            content: counter(page);
        }
    </style>
</head>
<body>

    <!-- Encabezado del Reporte -->
    <div class="header-container">
        <h1 class="company-name">LogiCorp S.A. de C.V.</h1>
        <h2 class="report-title">Reporte Ejecutivo de Ventas Mensuales</h2>
    </div>

    <!-- Metadatos de Emisión -->
    <table class="meta-table">
        <tr>
            <td><strong>Periodo:</strong> Mes en curso ({{ now()->locale('es')->monthName }} {{ now()->year }})</td>
            <td class="text-right"><strong>Fecha de Emisión:</strong> {{ $generationDate }}</td>
        </tr>
        <tr>
            <td><strong>Módulo:</strong> Gestión de Inventarios y Ventas</td>
            <td class="text-right"><strong>Estado:</strong> Consolidado Real</td>
        </tr>
    </table>

    <!-- Tabla de Datos -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="align-center" style="width: 10%;">ID Prod</th>
                <th style="width: 50%;">Nombre del Producto</th>
                <th class="align-right" style="width: 20%;">Unidades Vendidas</th>
                <th class="align-right" style="width: 20%;">Ingresos Totales</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportData as $row)
                <tr>
                    <td class="align-center">#{{ $row->product_id }}</td>
                    <td>{{ $row->product_name }}</td>
                    <td class="align-right">{{ number_format($row->total_quantity) }}</td>
                    <td class="align-right">${{ number_format($row->total_revenue, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="align-center" style="color: #a0aec0; padding: 20px;">
                        No se registraron ventas en el mes en curso.
                    </td>
                </tr>
            @endforelse
            
            <!-- Fila de Totales Generales -->
            @if(count($reportData) > 0)
                <tr class="totals-row">
                    <td colspan="2" class="align-right">TOTALES GENERALES:</td>
                    <td class="align-right">{{ number_format($grandTotalQuantity) }}</td>
                    <td class="align-right">${{ number_format($grandTotalRevenue, 2) }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- Pie de página formal con paginación automática -->
    <div class="footer">
        LogiCorp Corporativo - Documento Confidencial de Uso Interno - Página <span class="page-number"></span>
    </div>

</body>
</html>
