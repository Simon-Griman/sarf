<?php

namespace App\Http\Controllers;

use App\Models\Cargamento;
use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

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
        if ($factura->pdf_path && Storage::disk('local')->exists($factura->pdf_path)) {
            return $this->servirPdf($factura, $descargar);
        }

        $cargamento = Cargamento::withTrashed()
            ->with(['ruta', 'operacion'])
            ->findOrFail($factura->cargamento_id);
        $factura->setRelation('cargamento', $cargamento);

        $rutaPdf = 'facturas/'.$factura->numero_factura.'.pdf';
        $contenidoPdf = Pdf::loadView('pdfs.factura', compact('factura'))->output();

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
