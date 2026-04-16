{{-- MODAL 1 : AJOUTER UNE CATÉGORIE (INCLUDE) --}}
<div class="modal fade" id="modalAjoutCategorie" tabindex="-1" aria-labelledby="labelAjoutCat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header modal-header-violet">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-violet"><i class="bi bi-plus-lg"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelAjoutCat">Nouvelle catégorie</h5>
                        <p class="modal-sub">Remplissez les informations de la catégorie</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="ajout">
                <div class="modal-body modal-sb-body">
                    @if($errors->any() && old('_modal') === 'ajout')
                        <div class="alert-modal alert-modal-error">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_code">
                            Code <span class="req">*</span>
                            <span class="opt">— ex: 10, 500, 1001</span>
                        </label>
                        <input type="text"
                               id="add_code"
                               name="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code') }}"
                               placeholder="Ex: 10"
                               maxlength="20"
                               style="text-transform:uppercase"
                               required>
                        @error('code') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_libelle">
                            Libellé <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="add_libelle"
                               name="libelle"
                               class="form-control @error('libelle') is-invalid @enderror"
                               value="{{ old('libelle') }}"
                               placeholder="Ex: table"
                               maxlength="100"
                               required>
                        @error('libelle') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_seuil">
                            Seuil d'alerte <span class="req">*</span>
                            <span class="opt">— alerte si disponibles &lt; seuil</span>
                        </label>
                        <input type="number"
                               id="add_seuil"
                               name="seuil"
                               class="form-control @error('seuil') is-invalid @enderror"
                               value="{{ old('seuil', 1) }}"
                               min="0"
                               placeholder="1"
                               required>
                        @error('seuil') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Annuler
                    </button>
                    <button type="submit" class="btn-sb btn-violet">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
