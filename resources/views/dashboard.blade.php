@extends('layouts.app')

@section('title', 'Dashboard')
@section('crumb', 'Tableau de bord')

@section('content')

<div class="pg-hd">
    <div>
        <div class="pg-title">Tableau de bord</div>
        <div class="pg-sub">Tea-Sea Incubator · {{ now()->translatedFormat('d F Y') }}</div>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="stats">
    <div class="sc sc-blue">
        <span class="sc-ico"><i class="bi bi-box-seam-fill"></i></span>
        <div class="sc-val">{{ $totalArticles }}</div>
        <div class="sc-lbl">Articles enregistrés</div>
    </div>
    <div class="sc sc-teal">
        <span class="sc-ico"><i class="bi bi-check-circle-fill"></i></span>
        <div class="sc-val">{{ $totalDisponibles }}</div>
        <div class="sc-lbl">Disponibles</div>
        <div class="sc-note">Non attribués</div>
    </div>
    <div class="sc sc-violet">
        <span class="sc-ico"><i class="bi bi-link-45deg"></i></span>
        <div class="sc-val">{{ $totalAttributions }}</div>
        <div class="sc-lbl">Attributions actives</div>
    </div>
    <div class="sc sc-rose">
        <span class="sc-ico"><i class="bi bi-exclamation-triangle-fill"></i></span>
        <div class="sc-val">{{ $totalAlertes }}</div>
        <div class="sc-lbl">Catégories en alerte</div>
        <div class="sc-note">Stock bas</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:24px">

    {{-- RÉPARTITION PAR CATÉGORIE --}}
    <div class="card-sb">
        <div class="card-hd">
            <div class="card-title">Répartition par catégorie</div>
            <div class="card-sub">Total {{ $totalArticles }} articles</div>
        </div>
        <div style="padding:20px 22px">
            @forelse($parCategorie as $cat)
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                <div style="font-size:12px;color:var(--s600);width:160px;flex-shrink:0;font-weight:500">
                    {{ $cat['libelle'] }}
                </div>
                <div style="flex:1;height:24px;border-radius:7px;background:var(--s100);overflow:hidden">
                    @php $pct = $totalArticles > 0 ? round(($cat['total'] / $totalArticles) * 100) : 0; @endphp
                    <div style="width:{{ $pct }}%;height:100%;border-radius:7px;background:linear-gradient(90deg,#2563eb,#3b82f6);display:flex;align-items:center;padding-left:10px;font-size:11px;font-weight:700;color:#fff">
                        {{ $cat['total'] }}
                    </div>
                </div>
                <div style="font-size:12px;font-weight:700;color:var(--s700);width:28px;text-align:right">
                    {{ $cat['total'] }}
                </div>
            </div>
            @empty
            <p style="color:var(--s400);font-size:13px">Aucune catégorie avec des articles.</p>
            @endforelse
        </div>
    </div>

    {{-- 5 DERNIÈRES ATTRIBUTIONS --}}
    <div class="card-sb">
        <div class="card-hd">
            <div class="card-title">5 dernières attributions</div>
            <a href="{{ route('attributions.index') }}" class="btn-sb btn-g btn-xs">Tout voir →</a>
        </div>
        <div class="tl">
            @forelse($dernieresAttributions as $att)
            <div class="tl-r">
                <div class="tl-ln"></div>
                <div class="tl-d d-bl"></div>
                <div class="tl-b">
                    <div class="tl-t">{{ $att->article->nom }}</div>
                    <div class="tl-s">
                        → {{ $att->employe->nom }}
                        · {{ $att->date_attribution->format('d/m/Y') }}
                        · <span class="ctag">{{ $att->article->categorie->code }}</span>
                    </div>
                </div>
            </div>
            @empty
            <p style="color:var(--s400);font-size:13px">Aucune attribution enregistrée.</p>
            @endforelse
        </div>
    </div>

</div>

{{-- LIENS RAPIDES --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px">
    <button class="btn-sb btn-p" style="justify-content:center" data-bs-toggle="modal" data-bs-target="#modalAjoutArticle">
        <i class="bi bi-plus-lg"></i> Ajouter un article
    </button>
    <button class="btn-sb btn-g" style="justify-content:center" data-bs-toggle="modal" data-bs-target="#modalAjoutEmploye">
        <i class="bi bi-person-plus-fill"></i> Ajouter un employé
    </button>
    <button class="btn-sb btn-violet" style="justify-content:center" data-bs-toggle="modal" data-bs-target="#modalAjoutCategorie">
        <i class="bi bi-folder-plus"></i> Ajouter une catégorie
    </button>
    <a href="{{ route('historique.index') }}" class="btn-sb btn-g" style="justify-content:center">
        <i class="bi bi-clock-history"></i> Historique
    </a>
</div>

@include('articles.modals.ajout')
@include('employes.modals.ajout')
@include('categories.modals.ajout')

@endsection