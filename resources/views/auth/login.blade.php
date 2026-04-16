<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockBureau — Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --blue:#2563eb; --blue2:#3b82f6; --ink:#0b1628; --ink2:#132040; --s200:#e2e8f0; --s400:#94a3b8; --s500:#64748b; --s700:#334155; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; }
        .topnav { background:#0b1628; display:flex; align-items:center; padding:0 20px; gap:2px;
          border-bottom:1px solid rgba(255,255,255,.07); height:42px; }
        .tnav-link { display:flex; align-items:center; gap:6px; padding:0 13px; height:42px;
             font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase;
             color:rgba(255,255,255,.5); text-decoration:none; white-space:nowrap; }
        .tnav-link.active { color:#fff; background:var(--blue); }
        .tnav-link.disabled { pointer-events:none; cursor:default; opacity:.35; }
        .tnav-sep { width:1px; height:18px; background:rgba(255,255,255,.1); margin:0 4px; }
        .lw { min-height:calc(100vh - 42px); background:linear-gradient(145deg,#0b1628 0%,#132040 55%,#1a2d56 100%);
              display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden; }
        .lw-o { position:absolute; border-radius:50%;
                background:radial-gradient(circle,var(--blue2),transparent 65%); opacity:.12; }
        .lc { background:#fff; border-radius:18px; padding:44px 40px; width:100%;
              max-width:420px; box-shadow:0 24px 64px rgba(0,0,0,.4); position:relative; z-index:1; }
        .lc-logo { display:flex; align-items:center; gap:13px; margin-bottom:32px; }
        .lc-mk { width:46px; height:46px; border-radius:11px; background:linear-gradient(145deg,var(--ink2),var(--blue));
                 display:flex; align-items:center; justify-content:center; color:#fff;
                 font-family:'Syne',sans-serif; font-weight:800; font-size:15px; box-shadow:0 4px 14px rgba(37,99,235,.4); }
        .lc-brand { font-family:'Syne',sans-serif; font-size:17px; font-weight:800; color:var(--ink); }
        .lc-brand em { color:var(--blue); font-style:normal; }
        .lc-org { font-size:11px; color:var(--s400); margin-top:1px; }
        .lc-title { font-family:'Syne',sans-serif; font-size:26px; font-weight:800; color:var(--ink);
                    margin-bottom:6px; letter-spacing:-.02em; }
        .lc-sub { font-size:13px; color:var(--s500); margin-bottom:28px; line-height:1.6; }
        .lc-g { margin-bottom:18px; }
        .lc-lbl { font-size:12px; font-weight:600; color:var(--s700); display:block; margin-bottom:7px; }
        .lc-inp { width:100%; padding:11px 15px; border-radius:9px; border:1.5px solid var(--s200);
                  font-family:'DM Sans',sans-serif; font-size:14px; color:var(--ink); outline:none; }
        .lc-inp:focus { border-color:var(--blue2); box-shadow:0 0 0 3px rgba(59,130,246,.12); }
        .lc-inp.is-invalid { border-color:#dc2626; }
        .lc-err { font-size:12px; color:#dc2626; margin-top:5px; }
        .lc-btn { width:100%; padding:12px; border-radius:9px; background:linear-gradient(135deg,var(--blue),var(--blue2));
                  color:#fff; border:none; font-family:'Syne',sans-serif; font-size:14px; font-weight:700;
                  cursor:pointer; margin-top:6px; box-shadow:0 4px 16px rgba(37,99,235,.4); letter-spacing:.01em; }
        .lc-btn:hover { opacity:.9; }
        .lc-ft { text-align:center; margin-top:22px; font-size:11.5px; color:var(--s400);
                 display:flex; align-items:center; justify-content:center; gap:6px; }
    </style>
</head>
<body>
        <nav class="topnav">
    <a href="{{ route('login') }}" class="tnav-link active">
        <i class="bi bi-box-arrow-in-right"></i> Connexion
    </a>
    <div class="tnav-sep"></div>
    <span class="tnav-link disabled"><i class="bi bi-grid-1x2-fill"></i> Dashboard</span>
    <span class="tnav-link disabled"><i class="bi bi-folder2-open"></i> Catégories</span>
    <span class="tnav-link disabled"><i class="bi bi-box-seam-fill"></i> Articles</span>
    <span class="tnav-link disabled"><i class="bi bi-people-fill"></i> Employés</span>
    <span class="tnav-link disabled"><i class="bi bi-link-45deg"></i> Attributions</span>
    <div class="tnav-sep"></div>
    <span class="tnav-link disabled"><i class="bi bi-bell-fill"></i> Alertes</span>
    <span class="tnav-link disabled"><i class="bi bi-clock-history"></i> Historique</span>
</nav>
<div class="lw">

    <div class="lw-o" style="width:700px;height:700px;top:-280px;right:-180px"></div>
    <div class="lw-o" style="width:500px;height:500px;bottom:-200px;left:-120px"></div>

    <div class="lc">
        <div class="lc-logo">
            <div class="lc-mk">SB</div>
            <div>
                <div class="lc-brand">Stock<em>Bureau</em></div>
                <div class="lc-org">Tea-Sea Incubator · Yaoundé</div>
            </div>
        </div>

        <div class="lc-title">Espace Admin</div>
        <div class="lc-sub">Connectez-vous pour accéder au gestionnaire de stock de matériel de bureau.</div>

        @if($errors->any())
            <div class="lc-err" style="background:#fef2f2;padding:10px 14px;border-radius:8px;border:1px solid #fecaca;margin-bottom:16px">
                <i class="bi bi-x-circle-fill"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="lc-g">
                <label class="lc-lbl" for="email">Adresse e-mail</label>
                <input class="lc-inp @error('email') is-invalid @enderror"
                       id="email" type="email" name="email"
                       value="{{ old('email', 'admin@teasea.cm') }}" required autofocus>
            </div>

            <div class="lc-g">
                <label class="lc-lbl" for="password">Mot de passe</label>
                <input class="lc-inp @error('password') is-invalid @enderror"
                       id="password" type="password" name="password" required>
            </div>

            <button type="submit" class="lc-btn">Se connecter →</button>
        </form>

        <div class="lc-ft"><i class="bi bi-lock-fill"></i> Accès mono-utilisateur — Inscription désactivée</div>
    </div>
</div>
</body>
</html>