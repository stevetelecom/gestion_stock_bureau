@extends('layouts.app')
@section('title', 'Modifier article')
@section('crumb', 'Articles › Modifier')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Modifier : {{ $article->nom }}</div>
        <div class="pg-sub">ID : <span class="ctag">{{ $article->identifiant }}</span></div>
    </div>
    <a href="{{ route('articles.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:720px">
    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf @method('PUT')
        <div class="fw">
            <div class="fg2" style="margin-bottom:16px">
                <div class="fr">
                    <label class="flbl">Nom <i>*</i></label>
                    <input class="fi" name="nom" value="{{ old('nom', $article->nom) }}" required>
                </div>
                <div class="fr">
                    <label class="flbl">Identifiant physique <i>*</i></label>
                    <input class="fi mono-i @error('identifiant') is-invalid @enderror"
                           name="identifiant" value="{{ old('identifiant', $article->identifiant) }}" required>
                    @error('identifiant')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="fr sp" style="margin-bottom:16px">
                <label class="flbl">Catégorie <i>*</i></label>
                <select class="fse" name="categorie_id" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $article->categorie_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->code }} · {{ $cat->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="fr sp">
                <label class="flbl">Description</label>
                <textarea class="fta" name="description">{{ old('description', $article->description) }}</textarea>
            </div>
        </div>
        <div class="fft">
            <a href="{{ route('articles.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p"><i class="bi bi-floppy-fill"></i> Enregistrer</button>
        </div>
    </form>
</div>
@endsection