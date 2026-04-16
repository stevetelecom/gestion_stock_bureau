@extends('layouts.app')
@section('title', 'Catégories')
@section('crumb', 'Catégories')

@section('content')

<div class="banner b-violet">
    <div class="tri"></div>
    <div class="b-ico"><i class="bi bi-folder-fill"></i></div>
    <div class="b-txt">
        <h2>Catégories</h2>
        <p>Créez librement vos catégories selon votre propre codification</p>
    </div>
    <div class="b-stat">
        <div class="b-val">{{ $categories->count() }}</div>
        <div class="b-lbl">catégories actives</div>
    </div>
</div>

{{-- Bouton qui ouvre le modal Ajouter --}}
<div class="pg-hd">
    <button class="btn-sb btn-p" data-bs-toggle="modal" data-bs-target="#modalAjoutCategorie">
        <i class="bi bi-plus-lg"></i> Nouvelle catégorie
    </button>
</div>

<div class="card-sb">
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Libellé</th>
                <th>Total articles</th>
                <th>Disponibles</th>
                <th>Seuil alerte</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td><span class="ctag">{{ $cat->code }}</span></td>
                <td><div class="td-name">{{ $cat->libelle }}</div></td>
                <td><strong>{{ $cat->articles_count }}</strong></td>
                <td><strong>{{ $cat->disponibles }}</strong></td>
                <td>≥ {{ $cat->seuil }}</td>
                <td>
                    @if($cat->estEnAlerte())
                        <span class="bdg bg-red">
                            <i class="bi bi-exclamation-triangle-fill"></i> Alerte
                        </span>
                    @else
                        <span class="bdg bg-green">
                            <i class="bi bi-check-circle-fill"></i> Normal
                        </span>
                    @endif
                </td>
                <td>
                    <div class="td-act">
                        {{-- Bouton Voir → ouvre le modal avec les données --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-voir-categorie"
                                data-bs-toggle="modal"
                                data-bs-target="#modalVoirCategorie"
                                data-code="{{ $cat->code }}"
                                data-libelle="{{ $cat->libelle }}"
                                data-articles="{{ json_encode($cat->articles->map(fn($a) => ['nom' => $a->nom, 'identifiant' => $a->identifiant, 'employe' => $a->attribution ? $a->attribution->employe->nom : '—'])->toArray()) }}"
                                data-articles-count="{{ $cat->articles_count }}"
                                data-disponibles="{{ $cat->disponibles }}"
                                data-seuil="{{ $cat->seuil }}"
                                data-statut="{{ $cat->estEnAlerte() ? 'Alerte' : 'Normal' }}"
                                title="Voir">
                            <i class="bi bi-eye-fill"></i>
                        </button>

                        {{-- Bouton Modifier → ouvre le modal avec les données --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-edit-categorie"
                                data-bs-toggle="modal"
                                data-bs-target="#modalModifierCategorie"
                                data-id="{{ $cat->id }}"
                                data-code="{{ $cat->code }}"
                                data-libelle="{{ $cat->libelle }}"
                                data-seuil="{{ $cat->seuil }}"
                                title="Éditer">
                            <i class="bi bi-pencil-fill"></i>
                        </button>

                        {{-- Bouton Supprimer : visible uniquement si NO articles --}}
                        @if($cat->articles_count === 0)
                            <button type="button"
                                    class="btn-sb btn-danger btn-xs btn-supprimer-categorie"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSupprimerCategorie"
                                    data-id="{{ $cat->id }}"
                                    data-code="{{ $cat->code }}"
                                    data-libelle="{{ $cat->libelle }}"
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
                    Aucune catégorie.
                    <button class="btn-sb btn-p btn-xs" data-bs-toggle="modal" data-bs-target="#modalAjoutCategorie">
                        Créer la première →
                    </button>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


{{-- ============================================================ --}}
{{-- MODAL 1 : AJOUTER UNE CATÉGORIE                            --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalAjoutCategorie" tabindex="-1" aria-labelledby="labelAjoutCat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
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

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_code">
                            Code <span class="req">*</span>
                            <span class="opt">— ex: 10, 500, 1001</span>
                        </label>
                        <input type="text"
                               id="add_code"
                               name="code"
                               class="form-control-sb @error('code') is-invalid @enderror"
                               value="{{ old('code') }}"
                               placeholder="Ex: 10"
                               maxlength="20"
                               style="text-transform:uppercase"
                               required>
                        @error('code') <div class="form-err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_libelle">
                            Libellé <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="add_libelle"
                               name="libelle"
                               class="form-control-sb @error('libelle') is-invalid @enderror"
                               value="{{ old('libelle') }}"
                               placeholder="Ex: table"
                               maxlength="100"
                               required>
                        @error('libelle') <div class="form-err">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_seuil">
                            Seuil d'alerte <span class="req">*</span>
                            <span class="opt">— alerte si disponibles &lt; seuil</span>
                        </label>
                        <input type="number"
                               id="add_seuil"
                               name="seuil"
                               class="form-control-sb @error('seuil') is-invalid @enderror"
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


{{-- ============================================================ --}}
{{-- MODAL 2 : MODIFIER UNE CATÉGORIE                           --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalModifierCategorie" tabindex="-1" aria-labelledby="labelModifierCat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-orange"><i class="bi bi-pencil-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelModifierCat">Modifier la catégorie</h5>
                        <p class="modal-sub" id="edit_cat_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form method="POST" id="formModifierCategorie" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modifier">

                <div class="modal-body modal-sb-body">

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_code">
                            Code <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="edit_code"
                               name="code"
                               class="form-control-sb"
                               maxlength="20"
                               style="text-transform:uppercase"
                               required>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_libelle">
                            Libellé <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="edit_libelle"
                               name="libelle"
                               class="form-control-sb"
                               maxlength="100"
                               required>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_seuil">
                            Seuil d'alerte <span class="req">*</span>
                        </label>
                        <input type="number"
                               id="edit_seuil"
                               name="seuil"
                               class="form-control-sb"
                               min="0"
                               required>
                    </div>

                </div>

                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Annuler
                    </button>
                    <button type="submit" class="btn-sb btn-warning">
                        <i class="bi bi-check-lg"></i> Mettre à jour
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MODAL 3 : CONFIRMER SUPPRESSION CATÉGORIE                  --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalSupprimerCategorie" tabindex="-1" aria-labelledby="labelSupprimerCat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-danger"><i class="bi bi-trash3-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelSupprimerCat">Supprimer la catégorie</h5>
                        <p class="modal-sub">Cette action est irréversible</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body modal-sb-body">
                <p style="font-size:0.9rem;color:var(--s700);margin:0">
                    Voulez-vous vraiment supprimer la catégorie
                    <strong><span id="supprimer_cat_libelle">—</span></strong> ?
                </p>
            </div>

            <form method="POST" id="formSupprimerCategorie" action="">
                @csrf
                @method('DELETE')
                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Annuler
                    </button>
                    <button type="submit" class="btn-sb btn-danger">
                        <i class="bi bi-trash3-fill"></i> Supprimer
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MODAL 4 : VOIR DÉTAILS CATÉGORIE                            --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalVoirCategorie" tabindex="-1" aria-labelledby="labelVoirCat" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-teal"><i class="bi bi-eye-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelVoirCat">Détails de la catégorie</h5>
                        <p class="modal-sub" id="voir_cat_code">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body modal-sb-body">
                <div style="margin-bottom:20px">
                    <h6 style="font-size:0.9rem;font-weight:600;color:var(--s800);margin-bottom:8px">
                        <i class="bi bi-folder2-open"></i> {{ $cat->libelle }}
                    </h6>
                    <p style="font-size:0.8rem;color:var(--s500);margin:0">
                        Code: <span class="td-mono" style="color:var(--s700)">{{ $cat->code }}</span>
                    </p>
                </div>

                <div style="overflow-x:auto">
                    <table style="width:100%;font-size:0.85rem;border-collapse:collapse">
                        <thead>
                            <tr style="border-bottom:2px solid var(--s200)">
                                <th style="padding:10px;text-align:left;font-weight:600;color:var(--s700)">Article</th>
                                <th style="padding:10px;text-align:left;font-weight:600;color:var(--s700)">Identifiant</th>
                                <th style="padding:10px;text-align:left;font-weight:600;color:var(--s700)">Attribué à</th>
                            </tr>
                        </thead>
                        <tbody id="voir_cat_articles_tbody">
                            <tr>
                                <td colspan="3" style="padding:20px;text-align:center;color:var(--s400)">
                                    Aucun article
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer modal-sb-footer">
                <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Fermer</button>
            </div>

        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- STYLES                                                      --}}
{{-- ============================================================ --}}
<style>
.modal-sb {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.18);
}
.modal-sb-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    background: var(--s50);
    border-bottom: 1px solid var(--s100);
}
.modal-icon-title { display: flex; align-items: center; gap: 14px; }
.modal-ico {
    width: 42px; height: 42px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}
.modal-ico-violet { background: #ede9fe; color: #6d28d9; }
.modal-ico-orange { background: #ffedd5; color: #c2410c; }
.modal-ico-danger { background: #fee2e2; color: #b91c1c; }
.modal-title { margin: 0; font-size: 1rem; font-weight: 700; color: var(--s900, #0f172a); }
.modal-sub   { margin: 0; font-size: 0.78rem; color: var(--s400); }
.btn-close-sb {
    background: none; border: none; cursor: pointer;
    color: var(--s400); font-size: 1rem; padding: 6px;
    border-radius: 8px; transition: background .15s, color .15s;
}
.btn-close-sb:hover { background: var(--s100); color: var(--s700); }
.modal-sb-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }
.modal-sb-footer {
    display: flex; justify-content: flex-end; gap: 10px;
    padding: 16px 24px; background: var(--s50);
    border-top: 1px solid var(--s100);
}
.form-group-sb { display: flex; flex-direction: column; gap: 6px; }
.form-label-sb { font-size: 0.85rem; font-weight: 600; color: var(--s700); }
.req { color: #ef4444; }
.opt { font-weight: 400; color: var(--s400); font-size: 0.78rem; }
.form-control-sb {
    width: 100%; padding: 9px 12px;
    border: 1.5px solid var(--s200); border-radius: 8px;
    font-size: 0.9rem; color: var(--s800, #1e293b);
    background: #fff; outline: none;
    transition: border-color .2s, box-shadow .2s;
    box-sizing: border-box;
}
.form-control-sb:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(59,130,246,.12);
}
.form-control-sb.is-invalid { border-color: #ef4444; }
.form-err { font-size: 0.78rem; color: #ef4444; }
.alert-modal {
    padding: 10px 14px; border-radius: 8px;
    font-size: 0.85rem; font-weight: 500;
}
.alert-modal ul { margin: 0; padding-left: 18px; }
.alert-modal-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

/* Bouton violet pour catégories */
.btn-violet {
    background: linear-gradient(135deg, var(--violet), var(--violet2));
    color: #fff;
    box-shadow: 0 3px 10px rgba(124,58,237,.35);
    border: none;
}
.btn-violet:hover { box-shadow: 0 5px 18px rgba(124,58,237,.45); transform: translateY(-1px); }

/* Bouton warning pour modifier */
.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
    color: #fff; border: none;
}
.btn-warning:hover { background: linear-gradient(135deg, #d97706, #f59e0b); }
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

    // Remplir le modal Voir quand on clique sur un bouton
    document.querySelectorAll('.btn-voir-categorie').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const code = this.dataset.code;
            const libelle = this.dataset.libelle;
            const articlesJson = this.dataset.articles;
            const articles = JSON.parse(articlesJson || '[]');

            document.getElementById('voir_cat_code').textContent = code;
            
            // Mettre à jour le titre du modal avec le libellé
            document.getElementById('labelVoirCat').textContent = 'Catégorie: ' + libelle;

            // Remplir le tableau des articles
            const tbody = document.getElementById('voir_cat_articles_tbody');
            tbody.innerHTML = '';

            if (articles.length === 0) {
                const tr = document.createElement('tr');
                tr.innerHTML = '<td colspan="3" style="padding:20px;text-align:center;color:var(--s400)">Aucun article</td>';
                tbody.appendChild(tr);
            } else {
                articles.forEach(function (article) {
                    const tr = document.createElement('tr');
                    tr.style.borderBottom = '1px solid var(--s150)';
                    tr.innerHTML = '<td style="padding:10px;color:var(--s800)">' + article.nom + '</td>' +
                                   '<td style="padding:10px;color:var(--s700);font-family:monospace;font-size:0.8rem">' + article.identifiant + '</td>' +
                                   '<td style="padding:10px;color:var(--s700)">' + article.employe + '</td>';
                    tbody.appendChild(tr);
                });
            }
        });
    });

    // Remplir le modal Modifier quand on clique sur un bouton
    document.querySelectorAll('.btn-edit-categorie').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id      = this.dataset.id;
            const code    = this.dataset.code;
            const libelle = this.dataset.libelle;
            const seuil   = this.dataset.seuil;

            // ✅ URL complète avec url() de Laravel
            document.getElementById('formModifierCategorie').action =
                '{{ url("categories") }}/' + id;

            // Remplir les champs
            document.getElementById('edit_code').value    = code;
            document.getElementById('edit_libelle').value = libelle;
            document.getElementById('edit_seuil').value   = seuil;

            // Mettre à jour le sous-titre du modal
            document.getElementById('edit_cat_label').textContent = code + ' — ' + libelle;
        });
    });

    // Remplir le modal Supprimer quand on clique sur le bouton
    document.querySelectorAll('.btn-supprimer-categorie').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id      = this.dataset.id;
            const code    = this.dataset.code;
            const libelle = this.dataset.libelle;

            document.getElementById('formSupprimerCategorie').action =
                '{{ url("categories") }}/' + id;
            document.getElementById('supprimer_cat_libelle').textContent = libelle + ' (' + code + ')';
        });
    });

    // Rouvrir le modal Ajouter si erreur de validation
    @if(old('_modal') === 'ajout' && $errors->any())
        new bootstrap.Modal(document.getElementById('modalAjoutCategorie')).show();
    @endif

});
</script>

@endsection