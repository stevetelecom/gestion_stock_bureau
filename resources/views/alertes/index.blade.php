@extends('layouts.app')
@section('title', 'Alertes de stock')
@section('crumb', 'Alertes de stock')

@section('content')

<div class="banner b-amber">
    <div class="b-ico"><i class="bi bi-bell-fill"></i></div>
    <div class="b-txt">
        <h2>Alertes de stock bas</h2>
        <p>Catégories dont les articles disponibles >= seuil d'alerte</p>
    </div>
    <div class="b-stat">
        <div class="b-val">{{ $totalAlertes }}</div>
        <div class="b-lbl">alerte(s) active(s)</div>
    </div>
</div>

<div class="alert-grid">
    @forelse($categories as $cat)
    @php
        $cssCard  = $cat['niveau'] === 'critique' ? 'ac-red'
                  : ($cat['niveau'] === 'alerte'  ? 'ac-amber' : 'ac-green');
        $cssTop   = $cat['niveau'] === 'critique' ? 'ac-top-r'
                  : ($cat['niveau'] === 'alerte'  ? 'ac-top-a' : 'ac-top-g');
        $cssIco   = $cat['niveau'] === 'critique' ? 'ic-r'
                  : ($cat['niveau'] === 'alerte'  ? 'ic-a' : 'ic-g');
        $cssVal   = $cat['niveau'] === 'critique' ? 'v-r'
                  : ($cat['niveau'] === 'alerte'  ? 'v-a' : 'v-g');
        $cssBarf  = $cat['niveau'] === 'critique' ? 'bf-r'
                  : ($cat['niveau'] === 'alerte'  ? 'bf-a' : 'bf-g');
        $bdg      = $cat['niveau'] === 'critique' ? '<span class="bdg bg-red">Critique</span>'
                  : ($cat['niveau'] === 'alerte'  ? '<span class="bdg bg-amber">Alerte</span>'
                                                  : '<span class="bdg bg-green">Normal</span>');
    @endphp
    <div class="ac {{ $cssCard }}" style="{{ !$cat['enAlerte'] ? 'opacity:.5' : '' }}">
        <div class="ac-top {{ $cssTop }}">
            <div class="ac-ico {{ $cssIco }}"><i class="{{ $cat['icone'] }}"></i></div>
            <div>
                <div class="ac-cat">{{ $cat['libelle'] }}</div>
                <div class="ac-code">Code {{ $cat['code'] }}</div>
            </div>
            <div class="ac-badge">{!! $bdg !!}</div>
        </div>
        <div class="ac-bot">
            <div class="ac-row">
                <span class="ac-lbl">Disponibles</span>
                <span class="ac-val {{ $cssVal }}">{{ $cat['dispo'] }}</span>
            </div>
            <div class="ac-row">
                <span class="ac-lbl">Seuil</span>
                <span class="ac-val">≥ {{ $cat['seuil'] }}</span>
            </div>
            <div class="bar">
                <div class="bar-f {{ $cssBarf }}" style="width:{{ $cat['pct'] }}%"></div>
            </div>
            <div class="ac-note">{{ $cat['dispo'] }} disponible(s) / {{ $cat['total'] }} total</div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--s400)">
        Aucune catégorie enregistrée.
    </div>
    @endforelse
</div>

@endsection