@extends('layouts.app')
@section('title', 'Attributions')
@section('crumb', 'Attributions actives')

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


{{-- Nouvelle bannière/stat cards alignées --}}

<div style="display:flex;align-items:stretch;gap:22px;margin-bottom:0">
    <div class="banner b-emerald" style="margin-bottom:0;min-width:0;display:flex;flex-direction:column;justify-content:center;height:100%">
        <div class="tri"></div>
        <div class="b-ico"><i class="bi bi-link-45deg"></i></div>
        <div class="b-txt">
            <h2>Attributions</h2>
            <p>Attribuer ou restituer du matériel</p>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;flex:1;min-width:0">
        <div class="sc sc-blue">
            <span class="sc-ico"><i class="bi bi-link-45deg"></i></span>
            <div class="sc-val">{{ $totalActives }}</div>
            <div class="sc-lbl">Actives</div>
        </div>
        <div class="sc sc-teal">
            <span class="sc-ico"><i class="bi bi-check-lg"></i></span>
            <div class="sc-val">{{ $totalDisponibles }}</div>
            <div class="sc-lbl">Disponibles</div>
        </div>
        <div class="sc sc-rose">
            <span class="sc-ico"><i class="bi bi-clipboard-check-fill"></i></span>
            <div class="sc-val">{{ $totalHistorique }}</div>
            <div class="sc-lbl">Restitutions archivées</div>
        </div>
    </div>
</div>
<div class="pg-hd" style="margin:18px 0 22px 0">
    <button class="btn-sb btn-p" data-bs-toggle="modal" data-bs-target="#modalNouvelleAttribution">
        <i class="bi bi-plus-lg"></i> Nouvelle attribution
    </button>
</div>

{{-- Tableau --}}
<div class="card-sb" style="padding:0">
    <div class="card-hd">
        <div class="card-title">Attributions actives</div>
        <div class="card-sub">{{ $attributions->total() }} enregistrement(s)</div>
    </div>

    <form method="GET" class="tbar">
        <select class="t-sel" name="employe_id">
            <option value="">Tous les employés</option>
            @foreach($employes as $emp)
                <option value="{{ $emp->id }}" {{ request('employe_id') == $emp->id ? 'selected' : '' }}>
                    {{ $emp->nom }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn-sb btn-p btn-xs">Filtrer</button>
        <a href="{{ route('attributions.index') }}" class="btn-sb btn-g btn-xs">Réinitialiser</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Article</th>
                <th>Employé</th>
                <th>Catégorie</th>
                <th>Date d'attribution</th>
                <th>Date d'enregistrement</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attributions as $att)
            <tr>
                <td class="td-mono">{{ $loop->iteration }}</td>
                <td>
                    <div class="td-name">{{ $att->article->nom }}</div>
                    <div class="td-sub">{{ $att->article->identifiant }}</div>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="av" style="width:28px;height:28px;font-size:10px;flex-shrink:0">
                            {{ $att->employe->initiales }}
                        </div>
                        {{ $att->employe->nom }}
                    </div>
                </td>
                <td><span class="ctag">{{ $att->article->categorie->code }}</span></td>
                <td class="td-mono">{{ $att->date_attribution->format('d/m/Y') }}</td>
                <td class="td-mono">{{ $att->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div class="td-act" style="gap:6px">
                        {{-- Bouton Voir (toujours visible) --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-voir-attribution"
                                data-bs-toggle="modal"
                                data-bs-target="#modalVoirAttribution"
                                data-id="{{ $att->id }}"
                                data-article="{{ $att->article->nom }}"
                                data-identifiant="{{ $att->article->identifiant }}"
                                data-categorie="{{ $att->article->categorie->libelle }}"
                                data-etat="{{ $att->article->etat }}"
                                data-employe="{{ $att->employe->nom }}"
                                data-date="{{ $att->date_attribution->format('d/m/Y') }}"
                                data-created_at="{{ $att->created_at->timestamp }}"
                                title="Voir">
                            <i class="bi bi-eye-fill"></i>
                        </button>

                        {{-- Bouton Modifier (visible après 1h) --}}
                        <button type="button"
                                class="btn-sb btn-g btn-xs btn-edit-attribution"
                                data-bs-toggle="modal"
                                data-bs-target="#modalModifierAttribution"
                                data-id="{{ $att->id }}"
                                data-article_id="{{ $att->article_id }}"
                                data-article="{{ $att->article->nom }}"
                                data-identifiant="{{ $att->article->identifiant }}"
                                data-employe_id="{{ $att->employe_id }}"
                                data-date="{{ $att->date_attribution->format('Y-m-d') }}"
                                data-time="{{ $att->date_attribution->format('H:i') }}"
                                data-created_at="{{ $att->created_at->timestamp }}"
                                style="display:none"
                                title="Éditer">
                            <i class="bi bi-pencil-fill"></i>
                        </button>

                        {{-- Bouton Restituer --}}
                        <button type="button"
                                class="btn-sb btn-warn btn-xs btn-restituer"
                                data-bs-toggle="modal"
                                data-bs-target="#modalRestituer"
                                data-id="{{ $att->id }}"
                                data-nom="{{ $att->article->nom }}"
                                data-identifiant="{{ $att->article->identifiant }}"
                                data-employe="{{ $att->employe->nom }}"
                                title="Restituer">
                            <i class="bi bi-arrow-return-left"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:var(--s400)">
                    <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:8px;opacity:.4"></i>
                    Aucune attribution active.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($attributions->hasPages())
    <div class="pgn">
        <span class="pgn-i">{{ $attributions->firstItem() }}–{{ $attributions->lastItem() }} sur {{ $attributions->total() }}</span>
        <div>{{ $attributions->links() }}</div>
    </div>
    @endif
</div>


{{-- ============================================================ --}}
{{-- MODAL 1 : NOUVELLE ATTRIBUTION                              --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalNouvelleAttribution" tabindex="-1" aria-labelledby="labelNouvelleAttribution" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-blue"><i class="bi bi-plus-lg"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelNouvelleAttribution">Nouvelle attribution</h5>
                        <p class="modal-sub">Attribuer un article disponible à un employé</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('attributions.store') }}">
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

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="employe_id">
                            Employé <span class="req">*</span>
                        </label>
                        <select id="employe_id"
                                name="employe_id"
                                class="form-control-sb @error('employe_id') is-invalid @enderror"
                                required>
                            <option value="">— Sélectionner un employé —</option>
                            @foreach($employes as $emp)
                                <option value="{{ $emp->id }}" {{ old('employe_id') == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('employe_id')
                            <div class="form-err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="article_id">
                            Article disponible <span class="req">*</span>
                        </label>
                        <select id="article_id"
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
                        <label class="form-label-sb" for="date_attribution">
                            Date d'attribution <span class="req">*</span>
                        </label>
                        <input type="date"
                               id="date_attribution"
                               name="date_attribution"
                               class="form-control-sb @error('date_attribution') is-invalid @enderror"
                               value="{{ old('date_attribution', now()->format('Y-m-d')) }}"
                               placeholder="17/03/2026"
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
                        <i class="bi bi-check-lg"></i> Confirmer
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MODAL 2 : RESTITUER UN ARTICLE                              --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalRestituer" tabindex="-1" aria-labelledby="labelRestituer" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-orange"><i class="bi bi-arrow-return-left"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelRestituer">Restituer l'article</h5>
                        <p class="modal-sub" id="restituer_article_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form method="POST" id="formRestituer" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body modal-sb-body">

                    {{-- Infos de l'attribution --}}
                    <div class="restituer-info">
                        <div class="restituer-info-row">
                            <span class="restituer-info-lbl"><i class="bi bi-box-seam"></i> Article</span>
                            <span class="restituer-info-val" id="restituer_nom">—</span>
                        </div>
                        <div class="restituer-info-row">
                            <span class="restituer-info-lbl"><i class="bi bi-person-fill"></i> Employé</span>
                            <span class="restituer-info-val" id="restituer_employe">—</span>
                        </div>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="etat_restitution">
                            État de restitution <span class="req">*</span>
                        </label>
                        <select id="etat_restitution"
                                name="etat_restitution"
                                class="form-control-sb"
                                required>
                            <option value="">— Sélectionner l'état —</option>
                            <option value="neuf">Neuf</option>
                            <option value="abîmé">Abîmé</option>
                            <option value="hors_service">Hors service</option>
                            <option value="vole">Volé</option>
                        </select>

                        {{-- Badge preview dynamique --}}
                        <div id="etat_preview" style="display:none;margin-top:6px">
                            <span id="etat_badge" class="bdg"></span>
                        </div>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="date_retour">
                            Date de retour <span class="req">*</span>
                        </label>
                        <input type="date"
                               id="date_retour"
                               name="date_retour"
                               class="form-control-sb"
                               required>
                    </div>

                    <div class="restituer-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Cette action est irréversible. L'attribution sera archivée dans l'historique.
                    </div>

                </div>

                <div class="modal-footer modal-sb-footer">
                    <button type="button" class="btn-sb btn-g" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Annuler
                    </button>
                    <button type="submit" class="btn-sb btn-warn">
                        <i class="bi bi-arrow-return-left"></i> Confirmer la restitution
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MODAL 3 : VOIR LES DÉTAILS DE L'ATTRIBUTION                --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalVoirAttribution" tabindex="-1" aria-labelledby="labelVoirAttribution" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-teal"><i class="bi bi-eye-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelVoirAttribution">Détails de l'attribution</h5>
                        <p class="modal-sub" id="voir_att_identifiant_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body modal-sb-body">
                <div class="voir-grid">
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-box-seam"></i> Article</span>
                        <span class="voir-val" id="voir_att_article">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-upc-scan"></i> Identifiant</span>
                        <span class="voir-val td-mono" id="voir_att_identifiant">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-folder2-open"></i> Catégorie</span>
                        <span class="voir-val" id="voir_att_categorie">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-shield-check"></i> État</span>
                        <span class="voir-val" id="voir_att_etat_badge">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-person-fill"></i> Attribué à</span>
                        <span class="voir-val" id="voir_att_employe">—</span>
                    </div>
                    <div class="voir-row">
                        <span class="voir-lbl"><i class="bi bi-calendar3"></i> Date d'attribution</span>
                        <span class="voir-val" id="voir_att_date">—</span>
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
{{-- MODAL 4 : MODIFIER L'ATTRIBUTION                            --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalModifierAttribution" tabindex="-1" aria-labelledby="labelModifierAttribution" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-sb">

            <div class="modal-header modal-sb-header">
                <div class="modal-icon-title">
                    <span class="modal-ico modal-ico-orange"><i class="bi bi-pencil-fill"></i></span>
                    <div>
                        <h5 class="modal-title" id="labelModifierAttribution">Modifier l'attribution</h5>
                        <p class="modal-sub" id="edit_att_identifiant_label">—</p>
                    </div>
                </div>
                <button type="button" class="btn-close-sb" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form method="POST" id="formModifierAttribution" action="">
                @csrf
                @method('PUT')
                <div class="modal-body modal-sb-body">

                    <div style="background:var(--s50);border-radius:10px;padding:10px 14px;border-left:3px solid var(--amber);margin-bottom:8px">
                        <p style="font-size:0.81rem;color:var(--s600);margin:0">
                            <i class="bi bi-exclamation-triangle-fill" style="color:var(--amber)"></i>
                            Vous pouvez modifier cette attribution dans l'heure suivant sa création.
                        </p>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_employe_id">
                            Employé <span class="req">*</span>
                        </label>
                        <select id="edit_employe_id" name="employe_id"
                                class="form-control-sb" required>
                            <option value="">— Sélectionner un employé —</option>
                            @foreach($employes as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_article_id">
                            Article <span class="req">*</span>
                        </label>
                        <select id="edit_article_id" name="article_id" class="form-control-sb" disabled>
                            <option value="">— Sélectionner un article —</option>
                        </select>
                        <small style="font-size:0.75rem;color:var(--s400)">
                            L'article ne peut pas être modifié
                        </small>
                    </div>

                    <div class="form-group-sb">
                        <label class="form-label-sb" for="edit_date_attribution">
                            Date d'attribution <span class="req">*</span>
                        </label>
                        <input type="date" id="edit_date_attribution" name="date_attribution"
                               class="form-control-sb" required>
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
{{-- STYLES                                                      --}}
{{-- ============================================================ --}}
<style>
/* Alertes flash */
.alert-sb {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 16px;
    font-size: 0.9rem;
    font-weight: 500;
}
.alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

/* Modal container */
.modal-sb {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.18);
}

/* Header */
.modal-sb-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    background: var(--s50, #f8fafc);
    border-bottom: 1px solid var(--s100, #f1f5f9);
}
.modal-icon-title { display: flex; align-items: center; gap: 14px; }
.modal-ico {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
}
.modal-ico-blue   { background: #dbeafe; color: #1d4ed8; }
.modal-ico-orange { background: #ffedd5; color: #c2410c; }
.modal-title { margin: 0; font-size: 1rem; font-weight: 700; color: var(--s900, #0f172a); }
.modal-sub   { margin: 0; font-size: 0.78rem; color: var(--s400, #94a3b8); }

.btn-close-sb {
    background: none; border: none; cursor: pointer;
    color: var(--s400, #94a3b8); font-size: 1rem;
    padding: 6px; border-radius: 8px;
    transition: background .15s, color .15s;
}
.btn-close-sb:hover { background: var(--s100, #f1f5f9); color: var(--s700, #334155); }

/* Body */
.modal-sb-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }

/* Groupes de champs */
.form-group-sb { display: flex; flex-direction: column; gap: 6px; }
.form-label-sb { font-size: 0.85rem; font-weight: 600; color: var(--s700, #334155); }
.req { color: #ef4444; }

.form-control-sb {
    width: 100%; padding: 9px 12px;
    border: 1.5px solid var(--s200, #e2e8f0);
    border-radius: 8px; font-size: 0.9rem;
    color: var(--s800, #1e293b); background: #fff;
    outline: none; transition: border-color .2s, box-shadow .2s;
    box-sizing: border-box;
}
.form-control-sb:focus {
    border-color: var(--blue, #3b82f6);
    box-shadow: 0 0 0 3px rgba(59,130,246,.12);
}
.form-control-sb.is-invalid { border-color: #ef4444; }
.form-err  { font-size: 0.78rem; color: #ef4444; margin-top: 2px; }
.form-warn {
    padding: 10px 14px;
    background: #fffbeb; border: 1px solid #fde68a;
    border-radius: 8px; font-size: 0.82rem; color: #92400e;
}

/* Footer */
.modal-sb-footer {
    display: flex; justify-content: flex-end; gap: 10px;
    padding: 16px 24px;
    background: var(--s50, #f8fafc);
    border-top: 1px solid var(--s100, #f1f5f9);
}

/* Bloc infos restitution */
.restituer-info {
    background: var(--s50, #f8fafc);
    border: 1px solid var(--s100, #f1f5f9);
    border-radius: 10px;
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.restituer-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.87rem;
}
.restituer-info-lbl { color: var(--s400, #94a3b8); display: flex; align-items: center; gap: 6px; }
.restituer-info-val { font-weight: 600; color: var(--s800, #1e293b); }

/* Warning restitution */
.restituer-warning {
    padding: 10px 14px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 8px;
    font-size: 0.82rem;
    color: #9a3412;
    display: flex;
    align-items: center;
    gap: 8px;
}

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

    const DELAY_MODIFICATION = 3600; // 3600 secondes = 1 heure avant de pouvoir modifier

    // Fonction pour vérifier la visibilité du bouton "modifier" uniquement
    function updateModificationButtonsVisibility() {
        const now = Math.floor(Date.now() / 1000);

        // Boutons modifier - visibles seulement après 1h
        document.querySelectorAll('.btn-edit-attribution').forEach(btn => {
            const createdAt = parseInt(btn.dataset.created_at);
            const elapsed = now - createdAt;
            btn.style.display = elapsed >= DELAY_MODIFICATION ? 'block' : 'none';
        });
    }

    // Vérifier au chargement
    updateModificationButtonsVisibility();

    // Vérifier toutes les secondes
    setInterval(updateModificationButtonsVisibility, 1000);

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Modal VOIR Détails
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    document.querySelectorAll('.btn-voir-attribution').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const article   = this.dataset.article;
            const identifiant = this.dataset.identifiant;
            const categorie = this.dataset.categorie;
            const etat      = this.dataset.etat;
            const employe   = this.dataset.employe;
            const date      = this.dataset.date;

            document.getElementById('voir_att_article').textContent   = article;
            document.getElementById('voir_att_identifiant').textContent = identifiant;
            document.getElementById('voir_att_categorie').textContent = categorie;
            document.getElementById('voir_att_employe').textContent  = employe;
            document.getElementById('voir_att_date').textContent     = date;
            document.getElementById('voir_att_identifiant_label').textContent = identifiant;

            // Badge état
            const etatBadge = document.getElementById('voir_att_etat_badge');
            const etatsConfig = {
                'neuf':         { cls: 'bdg bg-green', icon: 'bi-patch-check-fill',         txt: 'Neuf' },
                'abîmé':        { cls: 'bdg bg-amber', icon: 'bi-exclamation-triangle-fill', txt: 'Abîmé' },
                'hors_service': { cls: 'bdg bg-red',   icon: 'bi-x-circle-fill',             txt: 'Hors service' },
                'vole':         { cls: 'bdg bg-rose',  icon: 'bi-shield-exclamation',        txt: 'Volé' },
            };
            if (etatsConfig[etat]) {
                const c = etatsConfig[etat];
                etatBadge.className = c.cls;
                etatBadge.innerHTML = '<i class="bi ' + c.icon + '"></i> ' + c.txt;
            }
        });
    });

    // Modal MODIFIER
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    document.querySelectorAll('.btn-edit-attribution').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const identifiant = this.dataset.identifiant;
            const date = this.dataset.date;
            const article_id = this.dataset.article_id;
            const article = this.dataset.article;
            const employe_id = this.dataset.employe_id;

            document.getElementById('formModifierAttribution').action = 
                '{{ url("attributions") }}/' + id;
            document.getElementById('edit_att_identifiant_label').textContent = identifiant;
            document.getElementById('edit_date_attribution').value = date;
            document.getElementById('edit_article_id').value = article_id;
            
            // Mettre à jour le select article avec le nom de l'article
            const selectArticle = document.getElementById('edit_article_id');
            if (!selectArticle.querySelector(`option[value="${article_id}"]`)) {
                const option = document.createElement('option');
                option.value = article_id;
                option.textContent = article;
                selectArticle.insertBefore(option, selectArticle.options[1]);
            }
            selectArticle.value = article_id;
            
            document.getElementById('edit_employe_id').value = employe_id;
        });
    });

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    // Modal RESTITUER
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
    document.querySelectorAll('.btn-restituer').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id          = this.dataset.id;
            const nom         = this.dataset.nom;
            const identifiant = this.dataset.identifiant;
            const employe     = this.dataset.employe;

            // Mettre à jour l'action du formulaire
            document.getElementById('formRestituer').action =
                '{{ url("attributions") }}/' + id + '/restituer';

            // Remplir les infos
            document.getElementById('restituer_nom').textContent     = nom + ' · ' + identifiant;
            document.getElementById('restituer_employe').textContent = employe;
            document.getElementById('restituer_article_label').textContent = identifiant;

            // Réinitialiser le select état et le badge
            document.getElementById('etat_restitution').value = '';
            document.getElementById('etat_preview').style.display = 'none';
        });
    });

    // Badge dynamique selon l'état sélectionné
    document.getElementById('etat_restitution').addEventListener('change', function () {
        const preview = document.getElementById('etat_preview');
        const badge   = document.getElementById('etat_badge');
        const configs = {
            'neuf':         { cls: 'bg-green', icon: 'bi-patch-check-fill',         txt: 'Neuf' },
            'abîmé':        { cls: 'bg-amber', icon: 'bi-exclamation-triangle-fill', txt: 'Abîmé' },
            'hors_service': { cls: 'bg-red',   icon: 'bi-x-circle-fill',             txt: 'Hors service' },
            'vole':         { cls: 'bg-rose',  icon: 'bi-shield-exclamation',        txt: 'Volé' },
        };
        if (this.value && configs[this.value]) {
            const c = configs[this.value];
            badge.className   = 'bdg ' + c.cls;
            badge.innerHTML   = '<i class="bi ' + c.icon + '"></i> ' + c.txt;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    // Ouvrir le modal Nouvelle Attribution si erreur de validation
    @if($errors->any())
        var modalAttr = new bootstrap.Modal(document.getElementById('modalNouvelleAttribution'));
        modalAttr.show();
    @endif

});
</script>

@endsection