@extends('layouts.app')
@section('title', 'Nouvel article')
@section('crumb', 'Articles › Nouveau')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Nouvel article</div>
        <div class="pg-sub">Enregistrez un nouveau matériel de bureau</div>
    </div>
    <a href="{{ route('articles.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:720px">
    <form method="POST" action="{{ route('articles.store') }}">
        @csrf
        <div class="fw">
            <div class="fg2" style="margin-bottom:16px">
                <div class="fr">
                    <label class="flbl">Nom de l'article <i>*</i></label>
                    <input class="fi @error('nom') is-invalid @enderror"
                           name="nom" value="{{ old('nom') }}"
                           placeholder="HP EliteBook 840 G8…" required>
                    @error('nom')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>

                <div class="fr">
                    <label class="flbl">Identifiant physique <i>*</i></label>
                    <input class="fi mono-i @error('identifiant') is-invalid @enderror"
                           name="identifiant" value="{{ old('identifiant') }}"
                           placeholder="ART-012, TEL-05…" required>
                    @error('identifiant')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                    <span class="fhint">Doit être unique — correspond à l'étiquette physique sur l'objet</span>
                </div>
            </div>

            <div class="fr sp" style="margin-bottom:16px">
                <label class="flbl">Catégorie <i>*</i></label>
                <select class="fse @error('categorie_id') is-invalid @enderror" name="categorie_id" required>
                    <option value="">— Choisir une catégorie —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->code }} · {{ $cat->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
            </div>

            <div class="fr sp">
                <label class="flbl">Description / Caractéristiques</label>
                <textarea class="fta" name="description"
                          placeholder="Core i5 11ème gen, 8 Go RAM, 256 Go SSD, Windows 11…">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="fft">
            <a href="{{ route('articles.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p"><i class="bi bi-check-lg"></i> Enregistrer l'article</button>
        </div>
    </form>
</div>
@endsection