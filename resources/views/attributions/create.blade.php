 @extends('layouts.app')
@section('title', 'Nouvelle attribution')
@section('crumb', 'Attributions › Nouvelle')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Nouvelle attribution</div>
        <div class="pg-sub">Attribuer un article disponible à un employé</div>
    </div>
    <a href="{{ route('attributions.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:680px">
    <form method="POST" action="{{ route('attributions.store') }}">
        @csrf
        <div class="fw">

            <div class="fr sp" style="margin-bottom:16px">
                <label class="flbl">Article disponible <i>*</i></label>
                <select class="fse @error('article_id') is-invalid @enderror" name="article_id" required>
                    <option value="">— Sélectionner un article —</option>
                    @foreach($articles as $art)
                        <option value="{{ $art->id }}" {{ old('article_id') == $art->id ? 'selected' : '' }}>
                            [{{ $art->identifiant }}] {{ $art->nom }} — {{ $art->categorie->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('article_id')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror

                @if($articles->isEmpty())
                    <div style="margin-top:8px;padding:10px 14px;background:var(--amber-lt);border-radius:9px;border:1px solid #fde68a;font-size:12px;color:var(--amber)">
                        <i class="bi bi-exclamation-triangle-fill"></i> Aucun article disponible. Restituez des articles ou ajoutez-en de nouveaux.
                    </div>
                @endif
            </div>

            <div class="fr sp">
                <label class="flbl">Employé <i>*</i></label>
                <select class="fse @error('employe_id') is-invalid @enderror" name="employe_id" required>
                    <option value="">— Sélectionner un employé —</option>
                    @foreach($employes as $emp)
                        <option value="{{ $emp->id }}" {{ old('employe_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->nom }} ({{ $emp->email }})
                        </option>
                    @endforeach
                </select>
                @error('employe_id')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
            </div>

            <div style="margin-top:14px;padding:10px 14px;background:var(--blue-lt);border-radius:9px;font-size:12px;color:var(--blue-dk)">
                <i class="bi bi-calendar-date"></i> La date d'attribution sera automatiquement fixée à aujourd'hui : <strong>{{ now()->format('d/m/Y') }}</strong>
            </div>
        </div>

        <div class="fft">
            <a href="{{ route('attributions.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p" {{ $articles->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-check-lg"></i> Confirmer l'attribution
            </button>
        </div>
    </form>
</div>
@endsection 
 