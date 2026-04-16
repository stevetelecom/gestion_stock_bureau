@extends('layouts.app')
@section('title', 'Nouvel employé')
@section('crumb', 'Employés › Nouveau')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Nouvel employé</div>
        <div class="pg-sub">Enregistrez un collaborateur Tea-Sea</div>
    </div>
    <a href="{{ route('employes.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:680px">
    <form method="POST" action="{{ route('employes.store') }}">
        @csrf
        <div class="fw">
            <div class="fg2" style="margin-bottom:16px">
                <div class="fr sp">
                    <label class="flbl">Nom complet <i>*</i></label>
                    <input class="fi @error('nom') is-invalid @enderror"
                           name="nom" value="{{ old('nom') }}"
                           placeholder="MEKONTSO Olivier Steve" required>
                    @error('nom')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>

                <div class="fr">
                    <label class="flbl">Sexe <i>*</i></label>
                    <select class="fse" name="sexe" required>
                        <option value="">— Choisir —</option>
                        <option value="M" {{ old('sexe') === 'M' ? 'selected' : '' }}>Masculin (M)</option>
                        <option value="F" {{ old('sexe') === 'F' ? 'selected' : '' }}>Féminin (F)</option>
                    </select>
                </div>

                <div class="fr">
                    <label class="flbl">Téléphone</label>
                    <input class="fi" name="telephone" value="{{ old('telephone') }}"
                           placeholder="+237 6XX XXX XXX">
                </div>

                <div class="fr sp">
                    <label class="flbl">Adresse e-mail <i>*</i></label>
                    <input class="fi @error('email') is-invalid @enderror"
                           type="email" name="email" value="{{ old('email') }}"
                           placeholder="olivier@teasea.cm" required>
                    @error('email')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="fft">
            <a href="{{ route('employes.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p"><i class="bi bi-check-lg"></i> Enregistrer</button>
        </div>
    </form>
</div>
@endsection