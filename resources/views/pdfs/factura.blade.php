<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $factura->numero_factura }}</title>
    <style>
        @page {
            margin: 40px;
        }

        body {
            color: #27272a;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1 {
            margin-bottom: 4px;
        }

        .muted {
            color: #71717a;
        }

        .details {
            border-collapse: collapse;
            margin-top: 24px;
            width: 100%;
        }

        .details td {
            border: 1px solid #d4d4d8;
            padding: 10px;
            vertical-align: top;
            width: 50%;
        }

        .placeholder {
            border: 1px solid #d4d4d8;
            margin-top: 28px;
            min-height: 180px;
            padding: 16px;
        }
    </style>
</head>
<body>
    <h1>Factura</h1>
    <p class="muted">Número {{ $factura->numero_factura }} · Documento preliminar</p>

    <table class="details">
        <tr>
            <td><strong>Número de embarque</strong><br>{{ $factura->cargamento->nro_embarque }}</td>
            <td><strong>Fecha de inicio</strong><br>{{ $factura->fecha_inicio->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Gerencia</strong><br>{{ $factura->gerencia }}</td>
            <td><strong>Cliente</strong><br>{{ $factura->cliente }}</td>
        </tr>
        <tr>
            <td><strong>Buque</strong><br>{{ $factura->cargamento->ruta?->buque ?? '—' }}</td>
            <td><strong>Operación</strong><br>{{ $factura->cargamento->operacion?->nombre ?? '—' }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Observaciones</strong><br>{{ $factura->observaciones ?: '—' }}</td>
        </tr>
    </table>

    <section class="placeholder">
        <h2>Detalle de la factura</h2>
        <p class="muted">El contenido detallado de la factura se incorporará en una próxima etapa.</p>
    </section>
</body>
</html>
