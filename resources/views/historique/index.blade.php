@extends('layouts.app')
@section('title', 'Historique')
@section('crumb', 'Historique des restitutions')

@section('content')

<div class="banner b-slate">
    <div class="b-ico"><i class="bi bi-clock-history"></i></div>
    <div class="b-txt">
        <h2>Historique des restitutions</h2>
        <p>Archive permanente — jamais modifiée ni supprimée</p>
    </div>
    <div class="b-stat">
        <div class="b-val">{{ $total }}</div>
        <div class="b-lbl">restitution(s) archivée(s)</div>
    </div>
</div>

<div class="card-sb">
    {{-- Filtres --}}
    <form method="GET" class="tbar">
        <input class="t-search" name="search" value="{{ request('search') }}"
               placeholder="🔍 Rechercher article ou employé…">

        <select class="t-sel" name="article_id">
            <option value="">Tous les articles</option>
            @foreach($articles as $art)
                <option value="{{ $art->id }}" {{ request('article_id') == $art->id ? 'selected' : '' }}>
                    {{ $art->nom }}
                </option>
            @endforeach
        </select>

        <select class="t-sel" name="employe_id">
            <option value="">Tous les employés</option>
            @foreach($employes as $emp)
                <option value="{{ $emp->id }}" {{ request('employe_id') == $emp->id ? 'selected' : '' }}>
                    {{ $emp->nom }}
                </option>
            @endforeach
        </select>

        <input type="date" class="t-sel" name="date_debut"
               value="{{ request('date_debut') }}" style="width:140px">
        <input type="date" class="t-sel" name="date_fin"
               value="{{ request('date_fin') }}" style="width:140px">

        <button type="submit" class="btn-sb btn-p btn-xs">Filtrer</button>
        <a href="{{ route('historique.index') }}" class="btn-sb btn-g btn-xs">Réinitialiser</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Article</th>
                <th>Employé</th>
                <th>Date d'attribution</th>
                <th>Date de retour</th>
                <th>Avant</th>
                <th>Après</th>
                <th>Durée (jour(s))</th>
            </tr>
        </thead>
        <tbody>
            @forelse($historique as $h)
            <tr>
                <td class="td-mono">{{ $loop->iteration }}</td>
                <td>
                    <div class="td-name">{{ $h->article->nom }}</div>
                    <div class="td-sub">{{ $h->article->identifiant }}</div>
                </td>
                <td>{{ $h->employe->nom }}</td>
                <td class="td-mono">{{ $h->date_attribution->format('d/m/Y') }}</td>
                <td class="td-mono">{{ $h->date_retour?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    @php
                        $etats = [
                            'neuf'         => ['cls' => 'bg-green', 'icon' => 'bi-patch-check-fill',         'txt' => 'Neuf'],
                            'abîmé'        => ['cls' => 'bg-amber', 'icon' => 'bi-exclamation-triangle-fill','txt' => 'Abîmé'],
                            'hors_service' => ['cls' => 'bg-red',   'icon' => 'bi-x-circle-fill',            'txt' => 'Hors service'],
                            'vole'         => ['cls' => 'bg-rose',  'icon' => 'bi-shield-exclamation',       'txt' => 'Volé'],
                        ];
                        $etatInitial = $etats[$h->etat_initial] ?? null;
                    @endphp
                    @if($etatInitial)
                        <span class="bdg {{ $etatInitial['cls'] }}">
                            <i class="bi {{ $etatInitial['icon'] }}"></i> {{ $etatInitial['txt'] }}
                        </span>
                    @else
                        <span style="color:var(--s400)">—</span>
                    @endif
                </td>
                <td>
                    @php
                        $etat = $etats[$h->etat_restitution] ?? null;
                    @endphp
                    @if($etat)
                        <span class="bdg {{ $etat['cls'] }}">
                            <i class="bi {{ $etat['icon'] }}"></i> {{ $etat['txt'] }}
                        </span>
                    @else
                        <span style="color:var(--s400)">—</span>
                    @endif
                </td>
                <td>
                    <span class="bdg bg-teal">{{ $h->duree }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:var(--s400)">
                    Aucune restitution archivée pour le moment.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($historique->hasPages())
    <div class="pgn">
        <span class="pgn-i">
            {{ $historique->firstItem() }}–{{ $historique->lastItem() }} sur {{ $historique->total() }}
        </span>
        <div>{{ $historique->links() }}</div>
    </div>
    @endif
</div>
@endsection