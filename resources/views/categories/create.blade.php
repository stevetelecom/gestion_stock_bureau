@extends('layouts.app')
@section('title', 'Nouvelle catégorie')
@section('crumb', 'Catégories › Nouvelle')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Nouvelle catégorie</div>
        <div class="pg-sub">Définissez un code, un libellé et un seuil d'alerte</div>
    </div>
    <a href="{{ route('categories.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:600px">
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="fw">
            <div class="fg3" style="margin-bottom:16px">

                <div class="fr">
                    <label class="flbl">Code <i>*</i></label>
                    <input class="fi mono-i @error('code') is-invalid @enderror"
                           name="code" value="{{ old('code') }}"
                           placeholder="10, 20, CAT-01…" required>
                    @error('code')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                    <span class="fhint">Identifiant unique de votre système de codification</span>
                </div>

                <div class="fr" style="grid-column:span 2">
                    <label class="flbl">Libellé <i>*</i></label>
                    <input class="fi @error('libelle') is-invalid @enderror"
                           name="libelle" value="{{ old('libelle') }}"
                           placeholder="Ordinateurs, Téléphones…" required>
                    @error('libelle')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>

            </div>

            <div class="fr" style="margin-bottom:16px">
                <label class="flbl">Seuil d'alerte <i>*</i></label>
                <input class="fi" type="number" name="seuil" value="{{ old('seuil', 2) }}" min="0" required style="max-width:160px">
                <span class="fhint">Déclenche une alerte quand les articles disponibles ≤ ce seuil</span>
            </div>
        </div>

        <div class="fft">
            <a href="{{ route('categories.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p"><i class="bi bi-check-lg"></i> Créer la catégorie</button>
        </div>
    </form>
</div>
@endsection