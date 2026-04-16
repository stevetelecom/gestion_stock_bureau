{{-- MODAL 1 : AJOUTER UN EMPLOYÉ (INCLUDE) --}}
<div class="modal fade" id="modalAjoutEmploye" tabindex="-1" aria-labelledby="labelAjoutEmp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header modal-header-teal">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-teal"><i class="bi bi-person-plus-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelAjoutEmp">Nouvel employé</h5>
                        <p class="modal-sub">Remplissez les informations de l'employé</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <form method="POST" action="{{ route('employes.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="ajout">
                <div class="modal-body modal-sb-body">
                    @if($errors->any() && old('_modal') === 'ajout')
                        <div class="alert-modal alert-modal-error">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_nom">Nom complet <span class="req">*</span></label>
                        <input type="text" id="add_nom" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="Ex: DUPONT Jean"
                               maxlength="150" required>
                        @error('nom') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb">Sexe <span class="req">*</span></label>
                        <div class="radio-group">
                            <label class="radio-opt {{ old('sexe') === 'M' ? 'radio-selected' : '' }}">
                                <input type="radio" name="sexe" value="M" {{ old('sexe') === 'M' ? 'checked' : '' }} required>
                                <i class="bi bi-gender-male"></i> Masculin
                            </label>
                            <label class="radio-opt {{ old('sexe') === 'F' ? 'radio-selected' : '' }}">
                                <input type="radio" name="sexe" value="F" {{ old('sexe') === 'F' ? 'checked' : '' }}>
                                <i class="bi bi-gender-female"></i> Féminin
                            </label>
                        </div>
                        @error('sexe') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_telephone">Téléphone <span class="opt">(optionnel)</span></label>
                        <input type="text" id="add_telephone" name="telephone"
                               class="form-control" value="{{ old('telephone') }}"
                               placeholder="Ex: 699 000 000" maxlength="30">
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_email">Adresse e-mail <span class="req">*</span></label>
                        <input type="email" id="add_email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="Ex: jean.dupont@entreprise.cm"
                               maxlength="150" required>
                        @error('email') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Annuler</button>
                    <button type="submit" class="btn-sb btn-teal"><i class="bi bi-check-lg"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
