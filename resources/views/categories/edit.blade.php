@extends('layouts.app')
@section('title', 'Modifier catégorie')
@section('crumb', 'Catégories › Modifier')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Modifier : {{ $categorie->libelle }}</div>
        <div class="pg-sub">Code actuel : <span class="ctag">{{ $categorie->code }}</span></div>
    </div>
    <a href="{{ route('categories.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:600px">
    <form method="POST" action="{{ route('categories.update', $categorie) }}">
        @csrf @method('PUT')
        <div class="fw">
            <div class="fg3" style="margin-bottom:16px">
                <div class="fr">
                    <label class="flbl">Code <i>*</i></label>
                    <input class="fi mono-i @error('code') is-invalid @enderror"
                           name="code" value="{{ old('code', $categorie->code) }}" required>
                    @error('code')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>
                <div class="fr" style="grid-column:span 2">
                    <label class="flbl">Libellé <i>*</i></label>
                    <input class="fi @error('libelle') is-invalid @enderror"
                           name="libelle" value="{{ old('libelle', $categorie->libelle) }}" required>
                </div>
            </div>
            <div class="fr" style="margin-bottom:16px">
                <label class="flbl">Seuil d'alerte <i>*</i></label>
                <input class="fi" type="number" name="seuil"
                       value="{{ old('seuil', $categorie->seuil) }}" min="0" required style="max-width:160px">
            </div>
        </div>
        <div class="fft">
            <a href="{{ route('categories.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p"><i class="bi bi-floppy-fill"></i> Enregistrer</button>
        </div>
    </form>
</div>
@endsection