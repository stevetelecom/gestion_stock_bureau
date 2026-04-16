@extends('layouts.app')
@section('title', 'Modifier employé')
@section('crumb', 'Employés › Modifier')

@section('content')
<div class="pg-hd">
    <div>
        <div class="pg-title">Modifier : {{ $employe->nom }}</div>
    </div>
    <a href="{{ route('employes.index') }}" class="btn-sb btn-g">← Retour</a>
</div>

<div class="card-sb" style="max-width:680px">
    <form method="POST" action="{{ route('employes.update', $employe) }}">
        @csrf @method('PUT')
        <div class="fw">
            <div class="fg2" style="margin-bottom:16px">
                <div class="fr sp">
                    <label class="flbl">Nom complet <i>*</i></label>
                    <input class="fi" name="nom" value="{{ old('nom', $employe->nom) }}" required>
                </div>
                <div class="fr">
                    <label class="flbl">Sexe <i>*</i></label>
                    <select class="fse" name="sexe" required>
                        <option value="M" {{ $employe->sexe === 'M' ? 'selected' : '' }}>Masculin (M)</option>
                        <option value="F" {{ $employe->sexe === 'F' ? 'selected' : '' }}>Féminin (F)</option>
                    </select>
                </div>
                <div class="fr">
                    <label class="flbl">Téléphone</label>
                    <input class="fi" name="telephone" value="{{ old('telephone', $employe->telephone) }}">
                </div>
                <div class="fr sp">
                    <label class="flbl">E-mail <i>*</i></label>
                    <input class="fi @error('email') is-invalid @enderror"
                           type="email" name="email" value="{{ old('email', $employe->email) }}" required>
                    @error('email')<div style="font-size:11px;color:var(--rose)">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="fft">
            <a href="{{ route('employes.index') }}" class="btn-sb btn-g">Annuler</a>
            <button type="submit" class="btn-sb btn-p"><i class="bi bi-floppy-fill"></i> Enregistrer</button>
        </div>
    </form>
</div>
@endsection