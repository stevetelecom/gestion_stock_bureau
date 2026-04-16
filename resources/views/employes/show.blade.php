@extends('layouts.app')
@section('title', 'Fiche — ' . $employe->nom)
@section('crumb', 'Employés › ' . $employe->nom)

@section('content')

{{-- En-tête --}}
<div class="pg-hd">
    <div>
        <div class="pg-title">{{ $employe->nom }}</div>
        <div class="pg-sub">Fiche employé · {{ $attributions->count() }} article(s) attribué(s)</div>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('employes.edit', $employe) }}" class="btn-sb btn-g">
            <i class="bi bi-pencil-fill"></i> Modifier
        </a>
        <a href="{{ route('employes.index') }}" class="btn-sb btn-g">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="g2" style="align-items:start">

    {{-- ============================================================
         COLONNE GAUCHE — Profil employé
    ============================================================ --}}
    <div style="display:flex;flex-direction:column;gap:22px">

        {{-- Carte profil principal --}}
        <div class="card-sb" style="padding:0">
            <div class="card-hd">
                <div class="card-title"><i class="bi bi-person-circle" style="margin-right:6px"></i>Profil</div>
            </div>

            <div style="padding:22px">

                {{-- Avatar + nom + sexe --}}
                <div style="display:flex;align-items:center;gap:14px;padding-bottom:20px;border-bottom:1px solid var(--s100);margin-bottom:20px">
                    <div class="av" style="width:56px;height:56px;font-size:17px;font-weight:700;flex-shrink:0;
                         background:linear-gradient(135deg,var(--ink2),var(--blue2))">
                        {{ $employe->initiales }}
                    </div>
                    <div>
                        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:var(--ink);margin-bottom:6px">
                            {{ $employe->nom }}
                        </div>
                        <span class="bdg {{ $employe->sexe === 'M' ? 'bg-blue' : 'bg-violet' }}">
                            @if($employe->sexe === 'M')
                                <i class="bi bi-gender-male"></i> Masculin
                            @else
                                <i class="bi bi-gender-female"></i> Féminin
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Infos de contact --}}
                <div style="display:flex;flex-direction:column;gap:13px">
                    <div style="display:flex;align-items:center;gap:12px;font-size:13px">
                        <i class="bi bi-telephone-fill" style="color:var(--s400);width:16px;flex-shrink:0"></i>
                        <span class="td-mono">{{ $employe->telephone ?? '—' }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;font-size:13px">
                        <i class="bi bi-envelope-fill" style="color:var(--s400);width:16px;flex-shrink:0"></i>
                        <span>{{ $employe->email }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;font-size:13px">
                        <i class="bi bi-calendar3" style="color:var(--s400);width:16px;flex-shrink:0"></i>
                        <span style="color:var(--s500)">Enregistré le {{ $employe->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Carte statistiques --}}
        <div class="card-sb" style="padding:0">
            <div class="card-hd">
                <div class="card-title"><i class="bi bi-bar-chart-fill" style="margin-right:6px"></i>Statistiques</div>
            </div>
            <div style="padding:18px;display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div style="background:var(--blue-lt);border-radius:10px;padding:16px;text-align:center">
                    <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--blue-dk)">
                        {{ $attributions->count() }}
                    </div>
                    <div style="font-size:11px;color:var(--blue-dk);opacity:.7;margin-top:3px">Attribués</div>
                </div>
                <div style="background:var(--teal-lt);border-radius:10px;padding:16px;text-align:center">
                    <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;color:var(--teal)">
                        {{ $employe->historiques->count() }}
                    </div>
                    <div style="font-size:11px;color:var(--teal);opacity:.7;margin-top:3px">Restitués</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ============================================================
         COLONNE DROITE — Articles attribués
    ============================================================ --}}
    <div class="card-sb" style="padding:0">
        <div class="card-hd">
            <div class="card-title">{{ $employe->nom }} — Articles attribués</div>
            <div class="card-sub">{{ $attributions->count() }} enregistrement(s)</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Identifiant</th>
                    <th>Article</th>
                    <th>Catégorie</th>
                    <th>Depuis</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attributions as $att)
                <tr>
                    <td class="td-mono">{{ $att->article->identifiant }}</td>
                    <td>
                        <div class="td-name">{{ $att->article->nom }}</div>
                        @if($att->article->description)
                            <div class="td-sub">{{ Str::limit($att->article->description, 40) }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="ctag">{{ $att->article->categorie->code }}</span>
                    </td>
                    <td class="td-mono">{{ $att->date_attribution->format('d/m/Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('attributions.restituer', $att) }}"
                              onsubmit="return confirm('Confirmer la restitution de {{ $att->article->nom }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sb btn-warn btn-xs">
                                <i class="bi bi-arrow-return-left"></i> Restituer
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:50px;color:var(--s400)">
                        <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:10px;opacity:.4"></i>
                        Aucun article attribué à cet employé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Historique récent --}}
        @if($employe->historiques->count() > 0)
        <div style="padding:16px 22px;border-top:1px solid var(--s100);background:var(--s50)">
            <div style="font-size:12px;font-weight:600;color:var(--s500);margin-bottom:10px;text-transform:uppercase;letter-spacing:.06em">
                <i class="bi bi-clock-history" style="margin-right:5px"></i>Dernières restitutions
            </div>
            <div style="display:flex;flex-direction:column;gap:6px">
                @foreach($employe->historiques->sortByDesc('created_at')->take(3) as $h)
                <div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--s600)">
                    <span><i class="bi bi-check-circle-fill" style="color:var(--teal2);margin-right:5px"></i>{{ $h->article->nom }}</span>
                    <span class="td-mono" style="font-size:11px">{{ $h->created_at->format('d/m/Y') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

</div>
@endsection