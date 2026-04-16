@extends('layouts.app')
@section('title', 'Article — ' . $article->nom)
@section('crumb', 'Articles › ' . $article->nom)

@section('content')

{{-- En-tête --}}
<div class="pg-hd">
    <div>
        <div class="pg-title">{{ $article->nom }}</div>
        <div class="pg-sub">Fiche article · ID: <span class="td-mono">{{ $article->identifiant }}</span></div>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('articles.edit', $article) }}" class="btn-sb btn-g">
            <i class="bi bi-pencil-fill"></i> Modifier
        </a>
        <a href="{{ route('articles.index') }}" class="btn-sb btn-g">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="g2" style="align-items:start">

    {{-- ============================================================
         COLONNE GAUCHE — Profil article
    ============================================================ --}}
    <div style="display:flex;flex-direction:column;gap:22px">

        {{-- Carte profil principal --}}
        <div class="card-sb" style="padding:0">
            <div class="card-hd">
                <div class="card-title"><i class="bi bi-box-seam-fill" style="margin-right:6px"></i>Profil</div>
            </div>

            <div style="padding:22px">

                {{-- Identifiant + nom --}}
                <div style="display:flex;flex-direction:column;gap:16px;padding-bottom:20px;border-bottom:1px solid var(--s100);margin-bottom:20px">
                    <div>
                        <div style="font-size:11px;font-weight:600;color:var(--s500);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">
                            Identifiant
                        </div>
                        <div style="font-family:'Courier New',monospace;font-size:15px;font-weight:600;color:var(--ink)">
                            {{ $article->identifiant }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:600;color:var(--s500);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">
                            Nom
                        </div>
                        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:var(--ink)">
                            {{ $article->nom }}
                        </div>
                    </div>
                </div>

                {{-- Catégorie --}}
                <div style="display:flex;flex-direction:column;gap:13px">
                    <div>
                        <div style="font-size:11px;font-weight:600;color:var(--s500);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">
                            Catégorie
                        </div>
                        <span class="ctag">{{ $article->categorie->code }}</span>
                        <span style="color:var(--ink)">{{ $article->categorie->libelle }}</span>
                    </div>

                    {{-- Description --}}
                    @if($article->description)
                    <div>
                        <div style="font-size:11px;font-weight:600;color:var(--s500);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">
                            Description
                        </div>
                        <p style="font-size:13px;color:var(--s700);line-height:1.6;margin:0">
                            {{ $article->description }}
                        </p>
                    </div>
                    @endif

                    {{-- Date d'ajout --}}
                    <div style="font-size:13px;color:var(--s600);border-top:1px solid var(--s100);padding-top:13px;margin-top:6px">
                        <i class="bi bi-calendar3" style="color:var(--s400);margin-right:6px"></i>
                        Enregistré le {{ $article->created_at->format('d/m/Y à H:i') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Carte disponibilité --}}
        <div class="card-sb" style="padding:0">
            <div class="card-hd">
                <div class="card-title"><i class="bi bi-check-circle-fill" style="margin-right:6px"></i>Disponibilité</div>
            </div>
            <div style="padding:18px;display:flex;gap:12px;align-items:center">
                @if($article->est_disponible)
                    <span class="bdg bg-green" style="font-size:14px">
                        <i class="bi bi-check-circle-fill"></i> Disponible
                    </span>
                    <span style="color:var(--s600);font-size:13px">Cet article n'est pas attribué</span>
                @else
                    <span class="bdg bg-red" style="font-size:14px">
                        <i class="bi bi-link-45deg"></i> Attribué
                    </span>
                    @if($article->attribution)
                        <span style="color:var(--s600);font-size:13px">
                            Attribué à 
                            <a href="{{ route('employes.show', $article->attribution->employe) }}" 
                               style="font-weight:600;color:var(--blue);text-decoration:none">
                                {{ $article->attribution->employe->nom }}
                            </a>
                        </span>
                    @endif
                @endif
            </div>
        </div>

    </div>

    {{-- ============================================================
         COLONNE DROITE — Historique
    ============================================================ --}}
    <div class="card-sb" style="padding:0">
        <div class="card-hd">
            <div class="card-title"><i class="bi bi-clock-history" style="margin-right:6px"></i>Historique</div>
            <div class="card-sub">{{ $article->historiques->count() }} restitution(s)</div>
        </div>

        @if($article->historiques->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Restitué le</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($article->historiques->sortByDesc('created_at') as $h)
                    <tr>
                        <td>
                            <a href="{{ route('employes.show', $h->employe) }}"
                               style="font-weight:600;color:var(--blue);text-decoration:none">
                                {{ $h->employe->nom }}
                            </a>
                        </td>
                        <td class="td-mono">{{ $h->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align:center;padding:50px;color:var(--s400)">
                <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:10px;opacity:.4"></i>
                Aucun historique. Cet article n'a jamais été restitué.
            </div>
        @endif

        {{-- Attribution actuelle --}}
        @if($article->attribution)
        <div style="padding:16px 22px;border-top:1px solid var(--s100);background:var(--s50)">
            <div style="font-size:12px;font-weight:600;color:var(--s500);margin-bottom:10px;text-transform:uppercase;letter-spacing:.06em">
                <i class="bi bi-person-check-fill" style="margin-right:5px"></i>Attribution actuelle
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;font-size:13px;color:var(--s700)">
                <span>
                    <a href="{{ route('employes.show', $article->attribution->employe) }}"
                       style="font-weight:600;color:var(--blue);text-decoration:none">
                        {{ $article->attribution->employe->nom }}
                    </a>
                </span>
                <span class="td-mono" style="font-size:12px;color:var(--s600)">
                    Depuis le {{ $article->attribution->date_attribution->format('d/m/Y') }}
                </span>
            </div>
        </div>
        @endif

    </div>

</div>
@endsection
