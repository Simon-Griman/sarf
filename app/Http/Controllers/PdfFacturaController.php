<?php

namespace App\Http\Controllers;

use App\Models\Cargamento;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Precio;
use App\Support\NumeroALetras;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PdfFacturaController extends Controller
{
    public function generarDocumento(Factura $factura)
    {
        return $this->respuestaPdf($factura);
    }

    public function descargarDocumento(Factura $factura)
    {
        return $this->respuestaPdf($factura, true);
    }

    private function respuestaPdf(Factura $factura, bool $descargar = false)
    {
        $cargamento = Cargamento::withTrashed()
            ->with(['ruta.terminalOrigen', 'ruta.terminalDestinos', 'operacion', 'parcelas.producto'])
            ->findOrFail($factura->cargamento_id);
        $factura->setRelation('cargamento', $cargamento);

        abort_if(
            $cargamento->parcelas->isEmpty(),
            422,
            'No se puede generar una factura sin parcelas registradas.',
        );

        $rutaPdf = 'facturas/'.$factura->numero_factura.'-v4.pdf';

        if ($factura->pdf_path === $rutaPdf && Storage::disk('local')->exists($rutaPdf)) {
            return $this->servirPdf($factura, $descargar);
        }

        $qrInfo = route('facturas.pdf', $factura);
        $qrcode = base64_encode(QrCode::format('png')->color(100, 100, 100)->size(100)->margin(1)->generate($qrInfo));

        $totalBarriles = (int) $cargamento->parcelas->sum('volumen');
        $precio = $totalBarriles > 0
            ? Precio::query()
                ->where('valor_minimo', '<=', $totalBarriles)
                ->where('valor_maximo', '>=', $totalBarriles)
                ->value('precio')
            : null;
        $cliente = Cliente::query()->where('nombre', $factura->cliente)->first();
        $fechaFinal = $cargamento->fecha_operacion;
        $fechaGeneracion = now();
        $baseImponible = $precio !== null ? round((float) $precio, 2) : null;
        $iva = $baseImponible !== null ? round($baseImponible * 0.16, 2) : null;
        $totalPagar = $baseImponible !== null ? round($baseImponible + $iva, 2) : null;
        $montoEnLetras = $totalPagar !== null ? NumeroALetras::convertir($totalPagar) : null;

        $contenidoPdf = Pdf::loadView('pdfs.factura', compact(
            'factura',
            'totalBarriles',
            'precio',
            'cliente',
            'fechaFinal',
            'fechaGeneracion',
            'baseImponible',
            'iva',
            'totalPagar',
            'montoEnLetras',
            'qrcode',
        ))->output();

        if (! Storage::disk('local')->put($rutaPdf, $contenidoPdf)) {
            throw new RuntimeException('No fue posible guardar el PDF de la factura.');
        }

        $factura->update(['pdf_path' => $rutaPdf]);

        return $this->servirPdf($factura, $descargar);
    }

    private function servirPdf(Factura $factura, bool $descargar)
    {
        return Storage::disk('local')->response(
            $factura->pdf_path,
            'factura-'.$factura->numero_factura.'.pdf',
            ['Content-Type' => 'application/pdf'],
            $descargar ? 'attachment' : 'inline',
        );
    }
}
