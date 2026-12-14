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
        .subitem {
            font-size: 10px;
            font-weight: bold;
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
    <h5>Llamado: {{ $contract->description . ' - ' . $contract->modality->description . ' - Contrato N° ' . $contract->number_year . ' - ' . $contract->provider->description }}</h5>
    <h5 style="color: red;">Detalle de Rubros de Componente: {{ $items[0]->component->description }}</h5>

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
                    @if ($item->rubro_id == '9999')
                        <td></td>
                        <td class="subitem">{{ $item->subitem->description }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    @else
                        <td class="center">{{ $item->item_number }}</td>
                        <td>{{ $item->rubro->code }} - {{ $item->rubro->description }}</td>
                        <td class="center">{{ $item->quantity }}</td>
                        <td class="center">{{ $item->rubro->orderPresentations->description }}</td>
                        <td class="center">{{ number_format($item->unit_price_mo, '0', ',', '.') }}</td>
                        <td class="center">{{ number_format($item->unit_price_mat, '0', ',', '.') }}</td>
                    @endif
                </tr>
            @endforeach
            {{-- Los totales van al final del tbody: un tfoot se repetiría en cada página del PDF --}}
            <tr class="total">
                <td colspan="4" class="num">TOTALES:</td>
                <td class="center">{{ number_format($tot_price_mo, '0', ',', '.') }}</td>
                <td class="center">{{ number_format($tot_price_mat, '0', ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td colspan="4" class="num">TOTAL GENERAL:</td>
                <td colspan="2" class="center">{{ number_format($tot_price_mo + $tot_price_mat, '0', ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>