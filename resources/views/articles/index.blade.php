@extends('layouts.app')
@section('title', 'Articles')
@section('crumb', 'Articles')

@section('content')

{{-- Messages flash --}}
{{-- @if(session('success'))
    <div class="alert-sb alert-success">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert-sb alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
@endif --}}

{{-- Banner --}}
<div class="banner b-blue">
    <div class="tri"></div>
    <div class="b-ico"><i class="bi bi-box-seam-fill"></i></div>
    <div class="b-txt">
        <h2>Articles</h2>
        <p>Disponibilité calculée automatiquement via la table attributions</p>
    </div>
    <div class="b-stat">
        <div class="b-val">{{ $articles->total() }}</div>
        <div class="b-lbl">articles enregistrés</div>
    </div>
</div>

{{-- Header avec bouton qui ouvre le modal Ajouter --}}
<div class="pg-hd">
    <button class="btn-sb btn-p" data-bs-toggle="modal" data-bs-target="#modalAjoutArticle">
        <i class="bi bi-plus-lg"></i> Nouvel article
    </button>
</div>

<div class="card-sb">
    {{-- Filtres --}}
    <form method="GET" action="{{ route('articles.index') }}" class="tbar">
        <input class="t-search" name="search" value="{{ request('search') }}" placeholder="🔍 Nom ou identifiant…">
        <select class="t-sel" name="categorie_id">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->libelle }} ({{ $cat->code }})
                </option>
            @endforeach
        </select>
        <select class="t-sel" name="disponibilite">
            <option value="">Toutes</option>
            <option value="disponible" {{ request('disponibilite') === 'disponible' ? 'selected' : '' }}>Disponibles</option>
            <option value="attribue"   {{ request('disponibilite') === 'attribue'   ? 'selected' : '' }}>Attribués</option>
        </select>
        <button type="submit" class="btn-sb btn-p btn-xs">Filtrer</button>
        <a href="{{ route('articles.index') }}" class="btn-sb btn-g btn-xs">Réinitialiser</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Identifiant</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>État</th>
                <th>Attribué à</th>
                <th>Ajouté le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
            <tr>
                <td><span class="td-mono">{{ $article->identifiant }}</span></td>
                <td>
                    <div class="td-name">{{ $article->nom }}</div>
                    @if($article->description)
                        <div class="td-sub">{{ Str::limit($article->description, 60) }}</div>
                    @endif
                </td>
                <td><span class="ctag">{{ $article->categorie->libelle }}</span></td>
                <td>
                    @php
                        $etatConfig = [
                            'neuf' => ['bg' => 'bg-green', 'icon' => 'bi-check-circle-fill', 'label' => 'Neuf'],
                            'abîmé' => ['bg' => 'bg-orange', 'icon' => 'bi-exclamation-triangle-fill', 'label' => 'Abîmé'],
                            'hors_service' => ['bg' => 'bg-red', 'icon' => 'bi-x-circle-fill', 'label' => 'Hors service'],
                            'vole' => ['bg' => 'bg-red', 'icon' => 'bi-exclamation-circle-fill', 'label' => 'Volé']
                        ];
                        $config = $etatConfig[$article->etat] ?? ['bg' => 'bg-gray', 'icon' => 'bi-question-circle', 'label' => ucfirst(str_replace('_', ' ', $article->etat))];
                    @endphp
                    <span class="bdg {{ $config['bg'] }}"><i class="bi {{ $config['icon'] }}"></i> {{ $config['label'] }}</span>
                </td>
                <td>
                    @if($article->attribution)
                        <a href="{{ route('employes.articles', $article->attribution->employe) }}"
                           style="font-weight:600;color:var(--blue);text-decoration:none">
                            {{ $article->attribution->employe->nom }}
                        </a><br>
                        <span class="td-mono" style="font-size:0.75rem;color:var(--s400)">{{ $article->attribution->date_attribution->format('d/m/Y') }}</span>
                    @else
                        <span style="color:var(--s400)">—</span>
                    @endif
                </td>
                <td class="td-mono">{{ $article->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div class="td-act">

                        {{-- Bouton Voir → ouvre modal --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-voir-article"
                                data-bs-toggle="modal"
                                data-bs-target="#modalVoirArticle"
                                data-nom="{{ $article->nom }}"
                                data-identifiant="{{ $article->identifiant }}"
                                data-categorie="{{ $article->categorie->libelle }}"
                                data-etat="{{ $article->etat }}"
                                data-description="{{ $article->description }}"
                                data-disponible="{{ $article->est_disponible ? 'disponible' : 'attribue' }}"
                                data-employe="{{ $article->attribution ? $article->attribution->employe->nom : '' }}"
                                data-date="{{ $article->created_at->format('d/m/Y H:i') }}"
                                title="Voir">
                            <i class="bi bi-eye-fill"></i>
                        </button>

                        {{-- Bouton Modifier → ouvre modal --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-edit-article"
                                data-bs-toggle="modal"
                                data-bs-target="#modalModifierArticle"
                                data-id="{{ $article->id }}"
                                data-nom="{{ $article->nom }}"
                                data-identifiant="{{ $article->identifiant }}"
                                data-description="{{ $article->description }}"
                                data-categorie="{{ $article->categorie_id }}"
                                data-etat="{{ $article->etat }}"
                                title="Éditer">
                            <i class="bi bi-pencil-fill"></i>
                        </button>

                        {{-- Bouton Supprimer → visible uniquement si disponible --}}
                        @if($article->est_disponible)
                            <button type="button"
                                    class="btn-sb btn-danger btn-xs btn-supprimer-article"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSupprimerArticle"
                                    data-id="{{ $article->id }}"
                                    data-nom="{{ $article->nom }}"
                                    data-identifiant="{{ $article->identifiant }}"
                                    title="Supprimer">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        @endif

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:var(--s400)">
                    Aucun article trouvé.
                    <button class="btn-sb btn-p btn-xs" data-bs-toggle="modal" data-bs-target="#modalAjoutArticle">
                        Ajouter le premier →
                    </button>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($articles->hasPages())
    <div class="pgn">
        <span class="pgn-i">{{ $articles->firstItem() }}–{{ $articles->lastItem() }} sur {{ $articles->total() }}</span>
        <div>{{ $articles->links() }}</div>
    </div>
    @endif
</div>


{{-- ============================================================ --}}
{{-- MODAL 1 : AJOUTER UN ARTICLE                                --}}
{{-- ============================================================ --}}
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
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_nom">Nom de l'article <span class="req">*</span></label>
                        <input type="text" id="add_nom" name="nom"
                               class="form-control-sb @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="Ex: Ordinateur portable Dell" required>
                        @error('nom') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_identifiant">Identifiant <span class="req">*</span></label>
                        <input type="text" id="add_identifiant" name="identifiant"
                               class="form-control-sb @error('identifiant') is-invalid @enderror"
                               value="{{ old('identifiant') }}" placeholder="Ex: ART-001, TEL-02…" required>
                        @error('identifiant') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_categorie_id">Catégorie <span class="req">*</span></label>
                        <select id="add_categorie_id" name="categorie_id"
                                class="form-control-sb @error('categorie_id') is-invalid @enderror" required>
                            <option value="">— Sélectionner une catégorie —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->libelle }} ({{ $cat->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_etat">État <span class="req">*</span></label>
                        <select id="add_etat" name="etat"
                                class="form-control-sb @error('etat') is-invalid @enderror" required>
                            <option value="neuf"         {{ old('etat') == 'neuf'         ? 'selected' : '' }}>Neuf</option>
                            <option value="abîmé"        {{ old('etat') == 'abîmé'        ? 'selected' : '' }}>Abîmé</option>
                            <option value="hors_service" {{ old('etat') == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                            <option value="vole"         {{ old('etat') == 'vole'         ? 'selected' : '' }}>Volé</option>
                        </select>
                        @error('etat') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_description">Description <span class="opt">(optionnel)</span></label>
                        <textarea id="add_description" name="description" class="form-control-sb"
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


{{-- ============================================================ --}}
{{-- MODAL 2 : MODIFIER UN ARTICLE                               --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalModifierArticle" tabindex="-1" aria-labelledby="labelModifierArticle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-orange"><i class="bi bi-pencil-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelModifierArticle">Modifier l'article</h5>
                        <p class="modal-sub" id="edit_article_identifiant_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <form method="POST" id="formModifierArticle" action="">
                @csrf
                @method('PUT')
                <div class="modal-body modal-sb-body">
                    <input type="hidden" name="_modal" value="modifier">
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_nom">Nom de l'article <span class="req">*</span></label>
                        <input type="text" id="edit_nom" name="nom" class="form-control-sb" placeholder="Nom de l'article" required>
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_identifiant">Identifiant <span class="req">*</span></label>
                        <input type="text" id="edit_identifiant" name="identifiant" class="form-control-sb" placeholder="Ex: ART-001" required>
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_categorie_id">Catégorie <span class="req">*</span></label>
                        <select id="edit_categorie_id" name="categorie_id" class="form-control-sb" required>
                            <option value="">— Sélectionner une catégorie —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->libelle }} ({{ $cat->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- ✅ id corrigé : edit_etat --}}
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_etat">État <span class="req">*</span></label>
                        <select id="edit_etat" name="etat" class="form-control-sb" required>
                            <option value="neuf">Neuf</option>
                            <option value="abîmé">Abîmé</option>
                            <option value="hors_service">Hors service</option>
                            <option value="vole">Volé</option>
                        </select>
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_description">Description <span class="opt">(optionnel)</span></label>
                        <textarea id="edit_description" name="description" class="form-control-sb" rows="3" placeholder="Description ou remarques…"></textarea>
                    </div>
                </div>
                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Annuler</button>
                    <button type="submit" class="btn-sb btn-warning"><i class="bi bi-check-lg"></i> Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MODAL 3 : VOIR UN ARTICLE                                   --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalVoirArticle" tabindex="-1" aria-labelledby="labelVoirArticle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-teal"><i class="bi bi-eye-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelVoirArticle">Détails de l'article</h5>
                        <p class="modal-sub" id="voir_identifiant_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body modal-sb-body">
                <div class="voir-grid">
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-tag-fill"></i> Nom</span>
                        <span class="voir-val" id="voir_nom">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-upc-scan"></i> Identifiant</span>
                        <span class="voir-val td-mono" id="voir_identifiant">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-folder2-open"></i> Catégorie</span>
                        <span class="voir-val" id="voir_categorie">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-shield-check"></i> État</span>
                        <span id="voir_etat_badge">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-circle-fill"></i> Disponibilité</span>
                        <span id="voir_disponibilite_badge">—</span>
                    </div>
                    <div class="voir-row" id="voir_employe_row">
                        <span class="voir-lbl"><i class="bi bi-person-fill"></i> Attribué à</span>
                        <span class="voir-val" id="voir_employe">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-calendar3"></i> Ajouté le</span>
                        <span class="voir-val td-mono" id="voir_date">—</span>
                    </div>
                    <div class="voir-row voir-row-full" id="voir_description_row">
                        <span class="voir-lbl"><i class="bi bi-text-paragraph"></i> Description</span>
                        <span class="voir-val" id="voir_description" style="white-space:pre-wrap;text-align:left">—</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer modal-sb-footer">
                <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Fermer</button>
            </div>
        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MODAL 4 : CONFIRMER SUPPRESSION                             --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalSupprimerArticle" tabindex="-1" aria-labelledby="labelSupprimerArticle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-danger"><i class="bi bi-trash3-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelSupprimerArticle">Supprimer l'article</h5>
                        <p class="modal-sub">Cette action est irréversible</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body modal-sb-body">
                <p style="font-size:0.9rem;color:var(--s700);margin:0">
                    Voulez-vous vraiment supprimer l'article
                    <strong id="supprimer_nom">—</strong>
                    <span class="td-mono" id="supprimer_identifiant" style="font-size:0.8rem;color:var(--s400)"></span> ?
                </p>
            </div>
            <form method="POST" id="formSupprimerArticle" action="">
                @csrf
                @method('DELETE')
                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Annuler</button>
                    <button type="submit" class="btn-sb btn-danger"><i class="bi bi-trash3-fill"></i> Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- STYLES                                                      --}}
{{-- ============================================================ --}}
<style>
.alert-sb {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px; border-radius: 10px;
    margin-bottom: 16px; font-size: 0.9rem; font-weight: 500;
}
.alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

.modal-sb { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.18); }

.modal-sb-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px; background: var(--s50, #f8fafc);
    border-bottom: 1px solid var(--s100, #f1f5f9);
}
.modal-icon-title { display: flex; align-items: center; gap: 14px; }
.modal-ico {
    width: 42px; height: 42px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}
.modal-ico-blue   { background: #dbeafe; color: #1d4ed8; }
.modal-ico-orange { background: #ffedd5; color: #c2410c; }
.modal-ico-teal   { background: #ccfbf1; color: #0f766e; }
.modal-ico-danger { background: #fee2e2; color: #b91c1c; }
.modal-title { margin: 0; font-size: 1rem; font-weight: 700; color: var(--s900, #0f172a); }
.modal-sub   { margin: 0; font-size: 0.78rem; color: var(--s400, #94a3b8); }

.btn-close-sb {
    background: none; border: none; cursor: pointer;
    color: var(--s400, #94a3b8); font-size: 1rem;
    padding: 6px; border-radius: 8px; transition: background .15s, color .15s;
}
.btn-close-sb:hover { background: var(--s100, #f1f5f9); color: var(--s700, #334155); }

.modal-sb-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }

.form-group-sb { display: flex; flex-direction: column; gap: 6px; }
.form-label-sb { font-size: 0.85rem; font-weight: 600; color: var(--s700, #334155); }
.req { color: #ef4444; }
.opt { font-weight: 400; color: var(--s400, #94a3b8); font-size: 0.8rem; }

.form-control-sb {
    width: 100%; padding: 9px 12px;
    border: 1.5px solid var(--s200, #e2e8f0);
    border-radius: 8px; font-size: 0.9rem;
    color: var(--s800, #1e293b); background: #fff;
    outline: none; transition: border-color .2s, box-shadow .2s;
    box-sizing: border-box;
}
.form-control-sb:focus { border-color: var(--blue, #3b82f6); box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
.form-control-sb.is-invalid { border-color: #ef4444; }
.form-err { font-size: 0.78rem; color: #ef4444; margin-top: 2px; }

.modal-sb-footer {
    display: flex; justify-content: flex-end; gap: 10px;
    padding: 16px 24px; background: var(--s50, #f8fafc);
    border-top: 1px solid var(--s100, #f1f5f9);
}
.btn-warning { background: #f97316; color: #fff; border: none; }
.btn-warning:hover { background: #ea6c0a; }

/* Modal Voir */
.voir-grid { display: flex; flex-direction: column; gap: 10px; }
.voir-row {
    display: flex; align-items: flex-start;
    justify-content: space-between; gap: 12px;
    padding: 10px 14px;
    background: var(--s50, #f8fafc);
    border-radius: 8px; font-size: 0.87rem;
}
.voir-row-full { flex-direction: column; gap: 6px; }
.voir-lbl { color: var(--s400, #94a3b8); display: flex; align-items: center; gap: 6px; white-space: nowrap; }
.voir-val { font-weight: 600; color: var(--s800, #1e293b); text-align: right; }
</style>


{{-- ============================================================ --}}
{{-- JAVASCRIPT                                                  --}}
{{-- ============================================================ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Initialiser les tooltips ────────────────────────────────
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl, {
            placement: 'bottom',
            delay: { show: 500, hide: 100 }
        });
    });

    // ── Modal MODIFIER ──────────────────────────────────────────
    document.querySelectorAll('.btn-edit-article').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id          = this.dataset.id;
            const nom         = this.dataset.nom;
            const identifiant = this.dataset.identifiant;
            const description = this.dataset.description;
            const categorie   = this.dataset.categorie;
            const etat        = this.dataset.etat;

            document.getElementById('formModifierArticle').action = '{{ url("articles") }}/' + id;
            document.getElementById('edit_nom').value         = nom;
            document.getElementById('edit_identifiant').value = identifiant;
            document.getElementById('edit_description').value = description || '';
            document.getElementById('edit_article_identifiant_label').textContent = identifiant;

            const selectCat = document.getElementById('edit_categorie_id');
            for (let o of selectCat.options) o.selected = (o.value == categorie);

            const selectEtat = document.getElementById('edit_etat');
            for (let o of selectEtat.options) o.selected = (o.value == etat);
        });
    });

    // ── Modal VOIR ───────────────────────────────────────────────
    const etatsConfig = {
        'neuf':         { cls: 'bdg bg-green', icon: 'bi-check-circle-fill',         txt: 'Neuf' },
        'abîmé':        { cls: 'bdg bg-orange', icon: 'bi-exclamation-triangle-fill', txt: 'Abîmé' },
        'hors_service': { cls: 'bdg bg-red',   icon: 'bi-x-circle-fill',             txt: 'Hors service' },
        'vole':         { cls: 'bdg bg-red',  icon: 'bi-exclamation-circle-fill',        txt: 'Volé' },
    };

    document.querySelectorAll('.btn-voir-article').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const nom         = this.dataset.nom;
            const identifiant = this.dataset.identifiant;
            const categorie   = this.dataset.categorie;
            const etat        = this.dataset.etat;
            const description = this.dataset.description;
            const disponible  = this.dataset.disponible;
            const employe     = this.dataset.employe;
            const date        = this.dataset.date;

            document.getElementById('voir_nom').textContent         = nom;
            document.getElementById('voir_identifiant').textContent = identifiant;
            document.getElementById('voir_categorie').textContent   = categorie;
            document.getElementById('voir_date').textContent        = date;
            document.getElementById('voir_identifiant_label').textContent = identifiant;

            // Badge état
            const etatEl = document.getElementById('voir_etat_badge');
            if (etatsConfig[etat]) {
                const c = etatsConfig[etat];
                etatEl.className = c.cls;
                etatEl.innerHTML = '<i class="bi ' + c.icon + '"></i> ' + c.txt;
            } else {
                etatEl.className = ''; etatEl.textContent = '—';
            }

            // Badge disponibilité
            const dispEl = document.getElementById('voir_disponibilite_badge');
            if (disponible === 'disponible') {
                dispEl.className = 'bdg bg-green';
                dispEl.innerHTML = '<i class="bi bi-check-circle-fill"></i> Disponible';
            } else {
                dispEl.className = 'bdg bg-red';
                dispEl.innerHTML = '<i class="bi bi-link-45deg"></i> Attribué';
            }

            // Employé
            const empRow = document.getElementById('voir_employe_row');
            if (employe) {
                document.getElementById('voir_employe').textContent = employe;
                empRow.style.display = 'flex';
            } else {
                empRow.style.display = 'none';
            }

            // Description
            const descRow = document.getElementById('voir_description_row');
            if (description) {
                document.getElementById('voir_description').textContent = description;
                descRow.style.display = 'flex';
            } else {
                descRow.style.display = 'none';
            }
        });
    });

    // ── Modal SUPPRIMER ──────────────────────────────────────────
    document.querySelectorAll('.btn-supprimer-article').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id          = this.dataset.id;
            const nom         = this.dataset.nom;
            const identifiant = this.dataset.identifiant;

            document.getElementById('formSupprimerArticle').action = '{{ url("articles") }}/' + id;
            document.getElementById('supprimer_nom').textContent         = nom;
            document.getElementById('supprimer_identifiant').textContent = '(' + identifiant + ')';
        });
    });

    // ── Ouvrir modal ajout si erreur de validation ───────────────
    @if(old('_modal') === 'ajout' && $errors->any())
        var modalAjout = new bootstrap.Modal(document.getElementById('modalAjoutArticle'));
        modalAjout.show();
    @endif

});
</script>

@endsection