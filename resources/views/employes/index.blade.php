@extends('layouts.app')
@section('title', 'Employés')
@section('crumb', 'Employés')

@section('content')

<div class="banner b-teal">
    <div class="tri"></div>
    <div class="b-ico"><i class="bi bi-person-fill"></i></div>
    <div class="b-txt">
        <h2>Employés</h2>
        <p>Gérez les employés et consultez leurs attributions</p>
    </div>
    <div class="b-stat">
        <div class="b-val">{{ $employes->total() }}</div>
        <div class="b-lbl">employés enregistrés</div>
    </div>
</div>

{{-- Bouton qui ouvre le modal Ajouter --}}
<div class="pg-hd">
    <button class="btn-sb btn-p" data-bs-toggle="modal" data-bs-target="#modalAjoutEmploye">
        <i class="bi bi-person-plus-fill"></i> Nouvel employé
    </button>
</div>

<div class="card-sb">
    <form method="GET" class="tbar">
        <input class="t-search" name="search" value="{{ request('search') }}"
               placeholder="🔍 Nom ou e-mail…">
        <button type="submit" class="btn-sb btn-p btn-xs">Filtrer</button>
        <a href="{{ route('employes.index') }}" class="btn-sb btn-g btn-xs">Réinitialiser</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Employé</th>
                <th>Sexe</th>
                <th>Téléphone</th>
                <th>E-mail</th>
                <th>Articles attribués</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employes as $emp)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div class="av" style="flex-shrink:0;font-size:12px">{{ $emp->initiales }}</div>
                        <div class="td-name">{{ $emp->nom }}</div>
                    </div>
                </td>
                <td>
                    <span class="bdg {{ $emp->sexe === 'M' ? 'bg-blue' : 'bg-violet' }}">
                        @if($emp->sexe === 'M')
                            <i class="bi bi-gender-male"></i> M
                        @else
                            <i class="bi bi-gender-female"></i> F
                        @endif
                    </span>
                </td>
                <td class="td-mono">{{ $emp->telephone ?? '—' }}</td>
                <td style="font-size:12px">{{ $emp->email }}</td>

                {{-- ✅ Colonne articles conditionnelle --}}
                <td>
                    @if($emp->attributions_count >= 2)
                        {{-- 2 articles et plus : juste le nombre (sans lien) --}}
                        <span class="bdg bg-blue">
                            <i class="bi bi-link-45deg"></i> {{ $emp->attributions_count }} articles
                        </span>
                    @elseif($emp->attributions_count === 1)
                        {{-- 1 seul article : affichage court --}}
                        @php $art = $emp->attributions->first()->article; @endphp
                        <div style="font-size:0.75rem;color:var(--s600);line-height:1.5">
                            <span style="font-weight:600;color:var(--s800)">{{ $art->nom }}</span><br>
                            <span class="td-mono" style="font-size:0.72rem">{{ $art->identifiant }}</span>
                            · <span>{{ ucfirst(str_replace('_', ' ', $art->etat)) }}</span>
                        </div>
                    @else
                        <button type="button"
                                class="btn-sb btn-p btn-xs btn-attribuer-article"
                                data-bs-toggle="modal"
                                data-bs-target="#modalAttribuerArticle"
                                data-employe_id="{{ $emp->id }}"
                                data-employe_nom="{{ $emp->nom }}"
                                style="padding:6px 12px;font-size:0.85rem">
                            <i class="bi bi-plus-lg"></i> Attribuer
                        </button>
                    @endif
                </td>

                <td>
                    <div class="td-act">

                        {{-- Bouton Voir → ouvre modal --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-voir-employe"
                                data-bs-toggle="modal"
                                data-bs-target="#modalVoirEmploye"
                                data-nom="{{ $emp->nom }}"
                                data-initiales="{{ $emp->initiales }}"
                                data-sexe="{{ $emp->sexe }}"
                                data-telephone="{{ $emp->telephone }}"
                                data-email="{{ $emp->email }}"
                                data-count="{{ $emp->attributions_count }}"
                                data-historiques="{{ $emp->historiques_count ?? $emp->historiques->count() }}"
                                data-date="{{ $emp->created_at->format('d/m/Y') }}"
                                data-articles-attribues="{{ json_encode($emp->attributions->map(fn($a) => ['nom' => $a->article->nom, 'identifiant' => $a->article->identifiant, 'etat' => $a->article->etat, 'description' => $a->article->description, 'categorie' => $a->article->categorie->libelle, 'date_attribution' => $a->date_attribution->format('d/m/Y')])->toArray()) }}"
                                data-articles-restitues="{{ json_encode($emp->historiques->map(fn($h) => ['nom' => $h->article->nom, 'identifiant' => $h->article->identifiant, 'etat' => $h->article->etat, 'description' => $h->article->description, 'categorie' => $h->article->categorie->libelle, 'etat_restitution' => $h->etat_restitution, 'date_attribution' => $h->date_attribution->format('d/m/Y'), 'date_restitution' => $h->created_at->format('d/m/Y')])->toArray()) }}"
                                title="Voir">
                            <i class="bi bi-eye-fill"></i>
                        </button>

                        {{-- Bouton Modifier → ouvre modal --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-edit-employe"
                                data-bs-toggle="modal"
                                data-bs-target="#modalModifierEmploye"
                                data-id="{{ $emp->id }}"
                                data-nom="{{ $emp->nom }}"
                                data-sexe="{{ $emp->sexe }}"
                                data-telephone="{{ $emp->telephone }}"
                                data-email="{{ $emp->email }}"
                                title="Éditer">
                            <i class="bi bi-pencil-fill"></i>
                        </button>

                        {{-- Bouton Supprimer → visible uniquement si aucune attribution --}}
                        @if($emp->attributions_count === 0)
                            <button type="button"
                                    class="btn-sb btn-danger btn-xs btn-supprimer-employe"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSupprimerEmploye"
                                    data-id="{{ $emp->id }}"
                                    data-nom="{{ $emp->nom }}"
                                    title="Supprimer">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:var(--s400)">
                    Aucun employé.
                    <button class="btn-sb btn-p btn-xs" data-bs-toggle="modal" data-bs-target="#modalAjoutEmploye">
                        Ajouter le premier →
                    </button>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($employes->hasPages())
    <div class="pgn">
        <span class="pgn-i">{{ $employes->firstItem() }}–{{ $employes->lastItem() }} sur {{ $employes->total() }}</span>
        <div>{{ $employes->links() }}</div>
    </div>
    @endif
</div>


{{-- ============================================================ --}}
{{-- MODAL 1 : AJOUTER UN EMPLOYÉ                               --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalAjoutEmploye" tabindex="-1" aria-labelledby="labelAjoutEmp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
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
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_nom">Nom complet <span class="req">*</span></label>
                        <input type="text" id="add_nom" name="nom"
                               class="form-control-sb @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="Ex: DUPONT Jean"
                               maxlength="150" required>
                        @error('nom') <div class="form-err">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group-sb">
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
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_telephone">Téléphone <span class="opt">(optionnel)</span></label>
                        <input type="text" id="add_telephone" name="telephone"
                               class="form-control-sb" value="{{ old('telephone') }}"
                               placeholder="Ex: 699 000 000" maxlength="30">
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="add_email">Adresse e-mail <span class="req">*</span></label>
                        <input type="email" id="add_email" name="email"
                               class="form-control-sb @error('email') is-invalid @enderror"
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


{{-- ============================================================ --}}
{{-- MODAL 2 : MODIFIER UN EMPLOYÉ                              --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalModifierEmploye" tabindex="-1" aria-labelledby="labelModifierEmp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-orange"><i class="bi bi-pencil-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelModifierEmp">Modifier l'employé</h5>
                        <p class="modal-sub" id="edit_emp_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <form method="POST" id="formModifierEmploye" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modifier">
                <div class="modal-body modal-sb-body">
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_nom">Nom complet <span class="req">*</span></label>
                        <input type="text" id="edit_nom" name="nom" class="form-control-sb" maxlength="150" required>
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb">Sexe <span class="req">*</span></label>
                        <div class="radio-group">
                            <label class="radio-opt" id="edit_radio_M">
                                <input type="radio" name="sexe" value="M" id="edit_sexe_M" required>
                                <i class="bi bi-gender-male"></i> Masculin
                            </label>
                            <label class="radio-opt" id="edit_radio_F">
                                <input type="radio" name="sexe" value="F" id="edit_sexe_F">
                                <i class="bi bi-gender-female"></i> Féminin
                            </label>
                        </div>
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_telephone">Téléphone <span class="opt">(optionnel)</span></label>
                        <input type="text" id="edit_telephone" name="telephone" class="form-control-sb" maxlength="30">
                    </div>
                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_email">Adresse e-mail <span class="req">*</span></label>
                        <input type="email" id="edit_email" name="email" class="form-control-sb" maxlength="150" required>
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
{{-- MODAL 3 : VOIR UN EMPLOYÉ                                  --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalVoirEmploye" tabindex="-1" aria-labelledby="labelVoirEmp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-teal"><i class="bi bi-person-circle"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelVoirEmp">Fiche employé</h5>
                        <p class="modal-sub" id="voir_emp_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body modal-sb-body" style="padding:20px;gap:14px">

                {{-- Avatar + nom + sexe --}}
                <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--s100)">
                    <div class="av" id="voir_emp_avatar"
                         style="width:52px;height:52px;font-size:16px;font-weight:700;flex-shrink:0;
                                background:linear-gradient(135deg,var(--ink2),var(--blue2))">
                        —
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:var(--ink);margin-bottom:6px"
                             id="voir_emp_nom">—</div>
                        <span id="voir_emp_sexe_badge">—</span>
                    </div>
                </div>

                {{-- Infos contact --}}
                <div style="display:flex;flex-direction:column;gap:10px">
                    <div id="voir_emp_tel_row" style="display:flex;align-items:center;gap:12px;font-size:13px">
                        <i class="bi bi-telephone-fill" style="color:var(--s400);width:16px;flex-shrink:0"></i>
                        <span class="td-mono" id="voir_emp_telephone">—</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;font-size:13px">
                        <i class="bi bi-envelope-fill" style="color:var(--s400);width:16px;flex-shrink:0"></i>
                        <span id="voir_emp_email">—</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;font-size:13px">
                        <i class="bi bi-calendar3" style="color:var(--s400);width:16px;flex-shrink:0"></i>
                        <span style="color:var(--s500)">Enregistré le <span id="voir_emp_date">—</span></span>
                    </div>
                </div>

                {{-- Statistiques --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:4px">
                    <div style="background:var(--blue-lt);border-radius:10px;padding:14px;text-align:center">
                        <div style="font-size:26px;font-weight:800;color:var(--blue-dk)" id="voir_emp_count">0</div>
                        <div style="font-size:11px;color:var(--blue-dk);opacity:.7;margin-top:2px">Attribués</div>
                    </div>
                    <div style="background:var(--teal-lt);border-radius:10px;padding:14px;text-align:center">
                        <div style="font-size:26px;font-weight:800;color:var(--teal)" id="voir_emp_historiques">0</div>
                        <div style="font-size:11px;color:var(--teal);opacity:.7;margin-top:2px">Restitués</div>
                    </div>
                </div>

                {{-- Articles attribués (actuellement) --}}
                <div id="voir_emp_articlesAttribues" style="display:none;border-top:1px solid var(--s100);padding-top:14px">
                    <div style="font-size:12px;font-weight:600;color:var(--s700);margin-bottom:10px">
                        <i class="bi bi-link-45deg"></i> Articles actuellement attribués
                    </div>
                    <div id="voir_emp_articlesAttribues_list" style="display:flex;flex-direction:column;gap:8px">
                    </div>
                </div>

                {{-- Articles restitués (historique) --}}
                <div id="voir_emp_articlesRestitues" style="display:none;border-top:1px solid var(--s100);padding-top:14px">
                    <div style="font-size:12px;font-weight:600;color:var(--s700);margin-bottom:10px">
                        <i class="bi bi-check-circle"></i> Articles restitués
                    </div>
                    <div id="voir_emp_articlesRestitues_list" style="display:flex;flex-direction:column;gap:8px">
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
{{-- MODAL 4 : CONFIRMER SUPPRESSION EMPLOYÉ                    --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalSupprimerEmploye" tabindex="-1" aria-labelledby="labelSupprimerEmp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content modal-sb">
            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-danger"><i class="bi bi-trash3-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelSupprimerEmp">Supprimer l'employé</h5>
                        <p class="modal-sub">Cette action est irréversible</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body modal-sb-body">
                <p style="font-size:0.9rem;color:var(--s700);margin:0">
                    Voulez-vous vraiment supprimer l'employé
                    <strong id="supprimer_emp_nom">—</strong> ?
                </p>
            </div>
            <form method="POST" id="formSupprimerEmploye" action="">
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
.modal-sb { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.18); }
.modal-sb-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px; background: var(--s50);
    border-bottom: 1px solid var(--s100);
}
.modal-icon-title { display: flex; align-items: center; gap: 14px; }
.modal-ico {
    width: 42px; height: 42px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}
.modal-ico-teal   { background: #ccfbf1; color: #0f766e; }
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
.form-label-sb  { font-size: 0.85rem; font-weight: 600; color: var(--s700); }
.req { color: #ef4444; }
.opt { font-weight: 400; color: var(--s400); font-size: 0.78rem; }
.form-control-sb {
    width: 100%; padding: 9px 12px;
    border: 1.5px solid var(--s200); border-radius: 8px;
    font-size: 0.9rem; color: var(--s800, #1e293b);
    background: #fff; outline: none;
    transition: border-color .2s, box-shadow .2s; box-sizing: border-box;
}
.form-control-sb:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
.form-control-sb.is-invalid { border-color: #ef4444; }
.form-err { font-size: 0.78rem; color: #ef4444; }
.alert-modal { padding: 10px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 500; }
.alert-modal ul { margin: 0; padding-left: 18px; }
.alert-modal-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

/* Radio buttons */
.radio-group { display: flex; gap: 10px; }
.radio-opt {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 9px 12px; border: 1.5px solid var(--s200); border-radius: 8px;
    cursor: pointer; font-size: 0.88rem; font-weight: 600; color: var(--s600);
    transition: all .15s; user-select: none;
}
.radio-opt input[type="radio"] { display: none; }
.radio-opt:hover { border-color: var(--teal2); color: var(--teal); background: var(--teal-lt); }
.radio-opt.radio-selected,
.radio-opt:has(input:checked) {
    border-color: var(--teal2); color: var(--teal);
    background: var(--teal-lt); box-shadow: 0 0 0 3px rgba(13,148,136,.1);
}

/* Boutons */
.btn-teal {
    background: linear-gradient(135deg, var(--teal), var(--teal2));
    color: #fff; border: none; box-shadow: 0 3px 10px rgba(13,148,136,.35);
}
.btn-teal:hover { box-shadow: 0 5px 18px rgba(13,148,136,.45); transform: translateY(-1px); }
.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
    color: #fff; border: none;
}
.btn-warning:hover { background: linear-gradient(135deg, #d97706, #f59e0b); }

/* Modal Voir */
.voir-grid { display: flex; flex-direction: column; gap: 10px; }
.voir-row {
    display: flex; align-items: center;
    justify-content: space-between; gap: 12px;
    padding: 10px 14px;
    background: var(--s50, #f8fafc);
    border-radius: 8px; font-size: 0.87rem;
}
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
    document.querySelectorAll('.btn-edit-employe').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id        = this.dataset.id;
            const nom       = this.dataset.nom;
            const sexe      = this.dataset.sexe;
            const telephone = this.dataset.telephone;
            const email     = this.dataset.email;

            document.getElementById('formModifierEmploye').action = '{{ url("employes") }}/' + id;
            document.getElementById('edit_nom').value       = nom;
            document.getElementById('edit_telephone').value = telephone !== 'null' ? telephone : '';
            document.getElementById('edit_email').value     = email;
            document.getElementById('edit_emp_label').textContent = nom;

            document.getElementById('edit_sexe_M').checked = (sexe === 'M');
            document.getElementById('edit_sexe_F').checked = (sexe === 'F');
        });
    });

    // ── Modal VOIR ───────────────────────────────────────────────
    document.querySelectorAll('.btn-voir-employe').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const nom         = this.dataset.nom;
            const initiales   = this.dataset.initiales;
            const sexe        = this.dataset.sexe;
            const telephone   = this.dataset.telephone;
            const email       = this.dataset.email;
            const count       = parseInt(this.dataset.count);
            const historiques = parseInt(this.dataset.historiques);
            const date        = this.dataset.date;
            const articlesAttribues = JSON.parse(this.dataset.articlesAttribues || '[]');
            const articlesRestitues = JSON.parse(this.dataset.articlesRestitues || '[]');

            // Nom + avatar + label
            document.getElementById('voir_emp_nom').textContent      = nom;
            document.getElementById('voir_emp_avatar').textContent   = initiales;
            document.getElementById('voir_emp_email').textContent    = email;
            document.getElementById('voir_emp_label').textContent    = nom;
            document.getElementById('voir_emp_date').textContent     = date;
            document.getElementById('voir_emp_count').textContent    = count;
            document.getElementById('voir_emp_historiques').textContent = historiques;

            // Badge sexe
            const sexeEl = document.getElementById('voir_emp_sexe_badge');
            if (sexe === 'M') {
                sexeEl.className = 'bdg bg-blue';
                sexeEl.innerHTML = '<i class="bi bi-gender-male"></i> Masculin';
            } else {
                sexeEl.className = 'bdg bg-violet';
                sexeEl.innerHTML = '<i class="bi bi-gender-female"></i> Féminin';
            }

            // Téléphone
            const telRow = document.getElementById('voir_emp_tel_row');
            if (telephone && telephone !== 'null') {
                document.getElementById('voir_emp_telephone').textContent = telephone;
                telRow.style.display = 'flex';
            } else {
                telRow.style.display = 'none';
            }

            // Articles attribués
            const divAttribues = document.getElementById('voir_emp_articlesAttribues');
            const listAttribues = document.getElementById('voir_emp_articlesAttribues_list');
            if (articlesAttribues.length > 0) {
                listAttribues.innerHTML = articlesAttribues.map(art => `
                    <div style="background:var(--blue-lt);border-radius:8px;padding:10px 12px;border-left:3px solid var(--blue)">
                        <div style="font-size:13px;font-weight:600;color:var(--ink);margin-bottom:4px">${art.nom}</div>
                        <div style="font-size:12px;color:var(--s600);display:grid;grid-template-columns:auto 1fr;gap:8px">
                            <span><strong>ID:</strong></span> <span class="td-mono">${art.identifiant}</span>
                            <span><strong>Catégorie:</strong></span> <span>${art.categorie}</span>
                            <span><strong>État:</strong></span> <span>${art.etat.replace(/_/g, ' ')}</span>
                            ${art.description ? `<span><strong>Desc:</strong></span> <span>${art.description}</span>` : ''}
                            <span><strong>Attribué:</strong></span> <span>${art.date_attribution}</span>
                        </div>
                    </div>
                `).join('');
                divAttribues.style.display = 'block';
            } else {
                divAttribues.style.display = 'none';
            }

            // Articles restitués
            const divRestitues = document.getElementById('voir_emp_articlesRestitues');
            const listRestitues = document.getElementById('voir_emp_articlesRestitues_list');
            if (articlesRestitues.length > 0) {
                listRestitues.innerHTML = articlesRestitues.map(art => `
                    <div style="background:var(--teal-lt);border-radius:8px;padding:10px 12px;border-left:3px solid var(--teal)">
                        <div style="font-size:13px;font-weight:600;color:var(--ink);margin-bottom:4px">${art.nom}</div>
                        <div style="font-size:12px;color:var(--s600);display:grid;grid-template-columns:auto 1fr;gap:8px">
                            <span><strong>ID:</strong></span> <span class="td-mono">${art.identifiant}</span>
                            <span><strong>Catégorie:</strong></span> <span>${art.categorie}</span>
                            <span><strong>État:</strong></span> <span>${art.etat.replace(/_/g, ' ')}</span>
                            ${art.description ? `<span><strong>Desc:</strong></span> <span>${art.description}</span>` : ''}
                            <span><strong>Attribué:</strong></span> <span>${art.date_attribution}</span>
                            <span><strong>Restitué:</strong></span> <span>${art.date_restitution}</span>
                            <span><strong>État retour:</strong></span> <span>${art.etat_restitution}</span>
                        </div>
                    </div>
                `).join('');
                divRestitues.style.display = 'block';
            } else {
                divRestitues.style.display = 'none';
            }
        });
    });

    // ── Modal SUPPRIMER ──────────────────────────────────────────
    document.querySelectorAll('.btn-supprimer-employe').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id  = this.dataset.id;
            const nom = this.dataset.nom;

            document.getElementById('formSupprimerEmploye').action = '{{ url("employes") }}/' + id;
            document.getElementById('supprimer_emp_nom').textContent = nom;
        });
    });

    // ── Rouvrir modal Ajouter si erreur de validation ────────────
    @if(old('_modal') === 'ajout' && $errors->any())
        new bootstrap.Modal(document.getElementById('modalAjoutEmploye')).show();
    @endif

    // ── Modal Attribuer Article ────────────────────────────────
    document.querySelectorAll('.btn-attribuer-article').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const employe_id = this.dataset.employe_id;
            const employe_nom = this.dataset.employe_nom;

            document.getElementById('attribuer_employe_id').value = employe_id;
            document.getElementById('attribuer_employe_nom').textContent = employe_nom;
        });
    });

});
</script>

{{-- ============================================================ --}}
{{-- MODAL : ATTRIBUER UN ARTICLE À UN EMPLOYÉ                  --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalAttribuerArticle" tabindex="-1" aria-labelledby="labelAttribuerArticle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-blue"><i class="bi bi-link-45deg"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelAttribuerArticle">Attribuer un article</h5>
                        <p class="modal-sub" id="attribuer_employe_nom">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form method="POST" id="formAttribuerArticle" action="{{ route('attributions.store') }}">
                @csrf
                <div class="modal-body modal-sb-body">

                    {{-- Erreurs de validation --}}
                    @if($errors->any())
                        <div class="alert-sb alert-error">
                            <ul class="mb-0" style="margin:0;padding-left:16px">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <input type="hidden" id="attribuer_employe_id" name="employe_id">

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="attribuer_article_id">
                            Article disponible <span class="req">*</span>
                        </label>
                        <select id="attribuer_article_id"
                                name="article_id"
                                class="form-control-sb @error('article_id') is-invalid @enderror"
                                required>
                            <option value="">— Sélectionner un article —</option>
                            @foreach($articles as $art)
                                <option value="{{ $art->id }}" {{ old('article_id') == $art->id ? 'selected' : '' }}>
                                    [{{ $art->identifiant }}] {{ $art->nom }} — {{ $art->categorie->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('article_id')
                            <div class="form-err">{{ $message }}</div>
                        @enderror
                        @if($articles->isEmpty())
                            <div class="form-warn">
                                <i class="bi bi-exclamation-triangle-fill"></i> Aucun article disponible.
                            </div>
                        @endif
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="attribuer_date_attribution">
                            Date d'attribution <span class="req">*</span>
                        </label>
                        <input type="date"
                               id="attribuer_date_attribution"
                               name="date_attribution"
                               class="form-control-sb @error('date_attribution') is-invalid @enderror"
                               value="{{ old('date_attribution', now()->format('Y-m-d')) }}"
                               required>
                        @error('date_attribution')
                            <div class="form-err">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Annuler
                    </button>
                    <button type="submit" class="btn-sb btn-p" {{ $articles->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-check-lg"></i> Attribuer
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection