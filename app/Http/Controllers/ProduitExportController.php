<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProduitExportController extends Controller
{
    /**
     * Génère ou télécharge le QR code SVG pointant vers la fiche publique du produit.
     */
    public function qrcode(Request $request, Produit $produit): Response
    {
        $this->authorize('update', $produit);

        $svg = $this->genererQrSvg(route('produits.show', $produit), 240);
        $headers = ['Content-Type' => 'image/svg+xml'];

        if ($request->boolean('download')) {
            $headers['Content-Disposition'] = 'attachment; filename="qrcode-'.$produit->slug.'.svg"';
        }

        return response($svg, 200, $headers);
    }

    /**
     * Génère et télécharge la fiche de traçabilité PDF du produit.
     */
    public function pdf(Produit $produit): Response
    {
        $this->authorize('view', $produit);

        $produit->load(['user', 'etapes']);
        $qrSvg = $this->genererQrSvg(route('produits.show', $produit), 130);
        $qrDataUri = 'data:image/svg+xml;base64,'.base64_encode($qrSvg);

        $pdf = Pdf::loadView('pdf.fiche-produit', [
            'produit' => $produit,
            'qrDataUri' => $qrDataUri,
        ])->setPaper('a4');

        return $pdf->download('fiche-tracabilite-'.$produit->slug.'.pdf');
    }

    /**
     * Génère un QR code au format SVG via BaconQrCode.
     */
    private function genererQrSvg(string $url, int $size = 200): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );

        return (new Writer($renderer))->writeString($url);
    }
}
