<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $factura->numero_factura }}</title>
    <style>
        @page {
            margin: 220px 40px 100px;
        }

        body {
            color: #18181b;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        table {
            border-collapse: collapse;
            table-layout: fixed;
            width: 100%;
        }

        .invoice-info {
            margin-bottom: 14px;
        }

        th,
        td {
            border: 1px solid #52525b;
            padding: 2px;
            vertical-align: top;
        }

        .invoice-info th {
            background: #f4f4f5;
            text-align: left;
            width: 50%;
        }

        .items th {
            background: #e4e4e7;
            text-align: center;
        }

        .description {
            width: 55%;
        }

        .quantity {
            text-align: center;
            width: 10%;
        }

        .unit-price,
        .total {
            text-align: right;
            width: 21%;
        }

        .description p {
            margin: 0 0 4px;
        }

        .invoice-summary {
            margin-top: 12px;
        }

        .amount-words {
            width: 68%;
        }

        .summary-values {
            padding: 0;
            width: 32%;
        }

        .summary-values table {
            border: 0;
        }

        .summary-values td {
            border: 0;
            border-bottom: 1px solid #52525b;
            padding: 4px 6px;
        }

        .summary-values tr:last-child td {
            border-bottom: 0;
            font-weight: bold;
        }

        .summary-values td:last-child {
            text-align: right;
            white-space: nowrap;
        }

        .payment-details {
            font-weight: bold;
        }

        .not-configured {
            color: #991b1b;
        }

        .qr-container {
            margin-top: 8px;
            text-align: right;
        }

        .qr-container img {
            height: 100px;
            width: 100px;
        }

        .espacio {
            display: block;
            height: 200px;
        }
    </style>
</head>
<body>
    <table class="invoice-info">
        <tr>
            <td>
                CLIENTE: {{ strtoupper($factura->cliente) }}
            </td>
            <td>
                FECHA: {{ $fechaGeneracion->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td>
                RIF: {{ $cliente?->rif ?? '—' }}
            </td>
            <td>
                FACTURA N.º: {{ $factura->numero_factura }}
            </td>
        </tr>
        <tr>
            <td>
                DIRECCIÓN: {{ $cliente?->direccion ?? '—' }}
            </td>
            <td rowspan="2">
                GERENCIA: {{ strtoupper($factura->gerencia) }}
            </td>
        </tr>
        <tr>
            <td>
                TELÉFONO: {{ $cliente?->telefono ?? '—' }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th class="description">DESCRIPCIÓN</th>
                <th class="quantity">CANTIDAD</th>
                <th class="unit-price">PRECIO UNITARIO</th>
                <th class="total">TOTAL</th>
            </tr>
        </thead>
        <tbody>
        <tr>
            <td>
                <p>
                    POR SERVICIO DE INSPECCIÓN DE HIDROCARBUROS A {{ strtoupper($factura->cliente) }}. 
                    <br>
                    @php
                        $tipoOperacion = \Illuminate\Support\Str::lower($factura->cargamento->operacion?->nombre ?? '');
                    @endphp

                    @if (in_array($tipoOperacion, ['carga', 'exportación'], true))
                        {{ strtoupper($factura->cargamento->ruta?->terminalOrigen?->nombre ?? '—') }}
                    @elseif (in_array($tipoOperacion, ['descarga', 'importación'], true))
                        {{ strtoupper($factura->cargamento->ruta?->terminalDestinos->pluck('nombre')->join(', ') ?: '—') }}
                    @else
                        —
                    @endif
                    
                     DEL {{ $factura->fecha_inicio?->format('d/m/Y') ?? '—' }} HASTA EL {{ $fechaFinal ? \Illuminate\Support\Carbon::parse($fechaFinal)->format('d/m/Y') : '—' }}<br>
                    
                    BUQUE: {{ strtoupper($factura->cargamento->ruta?->buque ?? '—') }}<br>
                    RUTA: {{ $factura->cargamento->ruta?->nro_ruta ?? '—' }}<br>
                    N.º DE EMBARQUE: {{ $factura->cargamento->nro_embarque }}<br>
                    TIPO DE OPERACIÓN: {{ strtoupper($factura->cargamento->operacion?->nombre ?? '—') }}<br>
                    PRODUCTO(S):
                    @forelse ($factura->cargamento->parcelas as $parcela)
                        {{ strtoupper($parcela->producto?->nombre ?? 'Producto') }}, 
                        VOL NETO EN BARRILES @60° F:{{ number_format((int) $parcela->volumen, 0, ',', '.') }} @if (! $loop->last), @endif
                    @empty
                        —
                    @endforelse
                </p>
                @if ($factura->observaciones)
                    <p><strong>OBSERVACIONES:</strong><br> {{ $factura->observaciones }}</p>
                @endif
                <span class="espacio"></span>
            </td>
            <td class="quantity">1</td>
            <td class="unit-price">
                @if ($precio !== null)
                    Bs. {{ number_format((float) $precio, 2, ',', '.') }}
                @else
                    <span class="not-configured">Sin precio configurado para {{ number_format($totalBarriles, 0, ',', '.') }} barriles</span>
                @endif
            </td>
            <td class="total">
                @if ($precio !== null)
                    Bs. {{ number_format((float) $precio, 2, ',', '.') }}
                @else
                    <span class="not-configured">Sin precio</span>
                @endif
            </td>
        </tr>
        </tbody>
    </table>

    <table class="invoice-summary">
        <tr>
            <td class="amount-words">
                SON: {{ $montoEnLetras ?? '—' }}
            </td>
            <td>
                TOTAL BASE IMPONIBLE: {{ $baseImponible !== null ? 'Bs. '.number_format($baseImponible, 2, ',', '.') : '—' }} <br>
                IVA 16% (Bs): {{ $iva !== null ? 'Bs. '.number_format($iva, 2, ',', '.') : '—' }}
            </td>
        </tr>
        <tr>
            <td>
                FAVOR DEPOSITAR EN LA CTA. CTE. #0102-0762-21-0000011853 A NOMBRE
                "SERVICIO AUTÓNOMO DE METROLOGÍA DE HIDROCARBUROS". BANCO DE VENEZUELA
            </td>
            <td>TOTAL A PAGAR (Bs): {{ $totalPagar !== null ? 'Bs. '.number_format($totalPagar, 2, ',', '.') : '—' }}</td>
        </tr>
    </table>

    <div class="qr-container">
        <img src="data:image/png;base64,{{ $qrcode }}" alt="Código QR para ver la factura">
    </div>
</body>
</html>
