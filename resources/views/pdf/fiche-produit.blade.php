<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche de traçabilité · {{ $produit->nom }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1B4332; font-size: 12px; line-height: 1.5; margin: 28px; }
        .header { border-bottom: 2px solid #2D6A4F; padding-bottom: 14px; margin-bottom: 18px; }
        .brand { font-size: 18px; font-weight: bold; color: #2D6A4F; }
        .title { font-size: 22px; font-weight: bold; margin: 6px 0 4px; color: #1B4332; }
        .meta { color: #3F6653; font-size: 11px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #B7E4C7; color: #1B4332; font-weight: bold; font-size: 10px; }
        .grid { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .grid td { border: 1px solid #B7E4C7; padding: 10px; background: #F0F7F2; width: 33.3%; }
        .kpi-label { font-size: 10px; color: #3F6653; text-transform: uppercase; }
        .kpi-value { font-size: 15px; font-weight: bold; color: #1B4332; margin-top: 2px; }
        .section-title { font-size: 15px; font-weight: bold; color: #2D6A4F; margin: 20px 0 10px; }
        .etape { border: 1px solid #B7E4C7; border-left: 4px solid #2D6A4F; padding: 10px 12px; margin-bottom: 10px; background: #FFFFFF; }
        .etape-head { font-weight: bold; font-size: 12px; color: #1B4332; }
        .etape-meta { font-size: 10px; color: #3F6653; margin-top: 2px; }
        .qr-box { float: right; text-align: center; border: 1px solid #B7E4C7; padding: 8px; background: #FFFFFF; }
        .qr-caption { font-size: 9px; color: #3F6653; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="qr-box">
            <img src="{{ $qrDataUri }}" alt="QR Code TraceVerte" width="110" height="110">
            <div class="qr-caption">Scanner pour vérifier</div>
        </div>
        <div class="brand">TraceVerte · Fiche de traçabilité</div>
        <div class="title">{{ $produit->nom }}</div>
        <div class="meta">
            {{ $produit->categorie }} · Origine : {{ $produit->origine }}
            @if ($produit->user)
                · Producteur : {{ $produit->user->organization ?: $produit->user->name }}
            @endif
        </div>
        <div style="margin-top: 8px;">
            <span class="badge">{{ $produit->label?->label() ?? 'Sans label' }}</span>
            @if ($produit->eco_grade)
                <span class="badge">Éco-Score {{ $produit->eco_grade }} ({{ $produit->eco_score }}/100)</span>
            @endif
        </div>
        <div style="clear: both;"></div>
    </div>

    <p>{{ $produit->description }}</p>

    <table class="grid">
        <tr>
            <td>
                <div class="kpi-label">Prix</div>
                <div class="kpi-value">{{ number_format((float) $produit->prix, 2, ',', ' ') }} DT</div>
            </td>
            <td>
                <div class="kpi-label">Distance totale</div>
                <div class="kpi-value">{{ number_format($produit->distance_totale, 2, ',', ' ') }} km</div>
            </td>
            <td>
                <div class="kpi-label">Empreinte carbone</div>
                <div class="kpi-value">{{ number_format($produit->empreinte_totale, 2, ',', ' ') }} kg CO₂e</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Parcours de traçabilité ({{ $produit->etapes->count() }} étapes)</div>

    @forelse ($produit->etapes as $etape)
        <div class="etape">
            <div class="etape-head">Étape {{ $etape->ordre }} · {{ $etape->type->label() }} — {{ $etape->acteur }}</div>
            <div class="etape-meta">
                {{ $etape->lieu }} · {{ $etape->date_etape->translatedFormat('d/m/Y') }} ·
                {{ number_format((float) $etape->distance_km, 2, ',', ' ') }} km ·
                {{ number_format((float) $etape->co2_kg, 2, ',', ' ') }} kg CO₂e
            </div>
            @if ($etape->description)
                <div style="margin-top: 4px; font-size: 11px;">{{ $etape->description }}</div>
            @endif
        </div>
    @empty
        <p class="meta">Aucune étape enregistrée pour ce produit.</p>
    @endforelse
</body>
</html>
