<!-- resources/views/reports/items_contracts.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Contrato</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
        }
        h5 {
            font-size: 11px;
            margin: 0 0 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 3px 4px;
            text-align: left;
            vertical-align: top;
        }
        th {
            font-size: 8.5px;
            background-color: #f2f2f2;
            text-align: center;
            vertical-align: middle;
        }
        td {
            font-size: 8.5px;
        }
        .center {
            text-align: center;
        }
        .num {
            text-align: right;
            white-space: nowrap;
        }
        .total td {
            font-size: 9px;
            font-weight: bold;
            background-color: #e0e0e0;
        }
        thead {
            display: table-header-group;
        }
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <h5>Contrato: {{ $contract->description }} - {{ $contract->provider->description }} </h5>
    <h5>Sub-Componente: {{ $items[0]->component->description }}</h5>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">N° item</th>
                <th style="width: 52%;">Rubro (Cod. - Descripción)</th>
                <th style="width: 7%;">Cant.</th>
                <th style="width: 9%;">Unid.</th>
                <th style="width: 13%;">Precio UNIT. Mano de Obra</th>
                <th style="width: 13%;">Precio UNIT. Materiales</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td class="center">{{ $item->item_number }}</td>
                    <td>{{ $item->rubro->code }} - {{ $item->rubro->description }}</td>
                    <td class="num">{{ $item->quantity }}</td>
                    <td class="center">{{ $item->rubro->orderPresentations->description }}</td>
                    <td class="num">{{ number_format($item->unit_price_mo, '0', ',', '.') }}</td>
                    <td class="num">{{ number_format($item->unit_price_mat, '0', ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="4" class="num">TOTALES:</td>
                <td class="num">{{ number_format($tot_price_mo, '0', ',', '.') }}</td>
                <td class="num">{{ number_format($tot_price_mat, '0', ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>