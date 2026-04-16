{{-- MODAL 1 : AJOUTER UN ARTICLE (INCLUDE) --}}
<div class="modal fade" id="modalAjoutArticle" tabindex="-1" aria-labelledby="labelAjoutArticle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-blue"><i class="bi bi-plus-lg"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelAjoutArticle">Nouvel article</h5>
                        <p class="modal-sub">Remplissez les informations de l'article</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <form method="POST" action="{{ route('articles.store') }}">
                @csrf
                <div class="modal-body modal-sb-body">
                    @if($errors->any() && old('_modal') === 'ajout')
                        <div class="alert-sb alert-error mb-3">
                            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <input type="hidden" name="_modal" value="ajout">
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_nom">Nom de l'article <span class="req">*</span></label>
                        <input type="text" id="add_nom" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="Ex: Ordinateur portable Dell" required>
                        @error('nom') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_identifiant">Identifiant <span class="req">*</span></label>
                        <input type="text" id="add_identifiant" name="identifiant"
                               class="form-control @error('identifiant') is-invalid @enderror"
                               value="{{ old('identifiant') }}" placeholder="Ex: ART-001, TEL-02…" required>
                        @error('identifiant') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_categorie_id">Catégorie <span class="req">*</span></label>
                        <select id="add_categorie_id" name="categorie_id"
                                class="form-control @error('categorie_id') is-invalid @enderror" required>
                            <option value="">— Sélectionner une catégorie —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->libelle }} ({{ $cat->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_etat">État <span class="req">*</span></label>
                        <select id="add_etat" name="etat"
                                class="form-control @error('etat') is-invalid @enderror" required>
                            <option value="neuf"         {{ old('etat') == 'neuf'         ? 'selected' : '' }}>Neuf</option>
                            <option value="abîmé"        {{ old('etat') == 'abîmé'        ? 'selected' : '' }}>Abîmé</option>
                            <option value="hors_service" {{ old('etat') == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                            <option value="vole"         {{ old('etat') == 'vole'         ? 'selected' : '' }}>Volé</option>
                        </select>
                        @error('etat') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb mb-3">
                        <label class="form-label-sb" for="add_description">Description <span class="opt">(optionnel)</span></label>
                        <textarea id="add_description" name="description" class="form-control"
                                  rows="3" placeholder="Description ou remarques…">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Annuler</button>
                    <button type="submit" class="btn-sb btn-p"><i class="bi bi-check-lg"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
