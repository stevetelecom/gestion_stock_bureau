@extends('layouts.app')
@section('title', 'Articles de ' . $employe->nom)
@section('crumb', 'Employés › Articles attribués')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Articles de {{ $employe->nom }}</div>
        <div class="pg-sub">{{ $attributions->count() }} article(s) actuellement attribué(s)</div>
    </div>
    <a href="{{ route('employes.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb">
    <table>
        <thead>
            <tr><th>Identifiant</th><th>Article</th><th>Catégorie</th><th>Date attribution</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($attributions as $att)
            <tr>
                <td class="td-mono">{{ $att->article->identifiant }}</td>
                <td><div class="td-name">{{ $att->article->nom }}</div></td>
                <td><span class="ctag">{{ $att->article->categorie->code }}</span> {{ $att->article->categorie->libelle }}</td>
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
            <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--s400)">Aucun article attribué.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection