<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockBureau — @yield('title', 'Tea-Sea Incubator')</title>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons 1.11 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ── Variables & Reset ───────────────────────────────────── */
        :root {
            --ink:#0b1628; --ink2:#132040; --ink3:#1c2f5a;
            --blue:#2563eb; --blue2:#3b82f6; --blue-lt:#eff6ff; --blue-dk:#1d4ed8;
            --violet:#7c3aed; --violet2:#8b5cf6; --violet-lt:#f5f3ff;
            --teal:#0d9488; --teal2:#14b8a6; --teal-lt:#f0fdfa;
            --emerald:#059669; --emerald2:#10b981; --emerald-lt:#ecfdf5;
            --amber:#d97706; --amber2:#f59e0b; --amber-lt:#fffbeb;
            --rose:#dc2626; --rose2:#f87171; --rose-lt:#fff1f2;
            --s50:#f8fafc; --s100:#f1f5f9; --s200:#e2e8f0; --s300:#cbd5e1;
            --s400:#94a3b8; --s500:#64748b; --s600:#475569; --s700:#334155;
            --white:#fff;
            --sh:0 1px 3px rgba(11,22,40,.07),0 1px 2px rgba(11,22,40,.04);
            --sh2:0 4px 20px rgba(11,22,40,.10);
            --r:10px; --r2:16px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--s50); color:var(--ink); font-size:14px; line-height:1.5; }
        h1,h2,h3,h4 { font-family:'Syne',sans-serif; }
        code { font-family:'JetBrains Mono',monospace; font-size:.85em; }

        /* ── Layout Shell ────────────────────────────────────────── */
        .shell { display:grid; grid-template-columns:260px 1fr; grid-template-rows:42px 64px 1fr; min-height:100vh; }

        /* ── TopNav (barre sombre en haut) ───────────────────────── */
        .topnav { grid-column:1/-1; background:#0b1628;
                  display:flex; align-items:center; padding:0 20px; gap:2px;
                  border-bottom:1px solid rgba(255,255,255,.07); }
        .tnav-link { display:flex; align-items:center; gap:6px; padding:0 13px; height:42px;
                     font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase;
                     color:rgba(255,255,255,.5); text-decoration:none;
                     transition:color .15s, background .15s; white-space:nowrap; border-radius:0; }
        .tnav-link:hover { color:rgba(255,255,255,.85); background:rgba(255,255,255,.06); }
        .tnav-link.active { color:#fff; background:var(--blue); }
        .tnav-link .tnav-ic { font-size:12px; }
        .tnav-sep { width:1px; height:18px; background:rgba(255,255,255,.1); margin:0 4px; }

        /* ── Topbar ──────────────────────────────────────────────── */
        .topbar { grid-column:1/-1; background:var(--white); border-bottom:1px solid var(--s200);
                  display:flex; align-items:center; padding:0 28px; gap:18px; box-shadow:var(--sh);
                  position:sticky; top:0; z-index:100; }
        .brand { display:flex; align-items:center; gap:11px; text-decoration:none; }
        .bm { width:36px; height:36px; border-radius:9px; background:linear-gradient(145deg,var(--ink3),var(--blue));
              display:flex; align-items:center; justify-content:center; color:#fff;
              font-family:'Syne',sans-serif; font-weight:800; font-size:13px; box-shadow:0 2px 8px rgba(37,99,235,.4); }
        .bn { font-family:'Syne',sans-serif; font-size:16px; font-weight:700; color:var(--ink); }
        .bn em { color:var(--blue); font-style:normal; }
        .tb-mid { flex:1; }
        .tb-crumb { font-size:12px; color:var(--s400); }
        .tb-crumb b { color:var(--s700); font-weight:600; }
        .tb-end { display:flex; align-items:center; gap:12px; }
        .notif-btn { width:36px; height:36px; border-radius:9px; border:1px solid var(--s200); background:var(--white);
                     text-decoration:none; display:flex; align-items:center; justify-content:center;
                     font-size:16px; position:relative; transition:all .18s; color:var(--s600); }
        .notif-btn:hover { background:var(--s100); }
        .nb { position:absolute; top:-3px; right:-3px; width:17px; height:17px; border-radius:50%;
              background:var(--rose); color:#fff; font-size:9px; font-weight:700;
              display:flex; align-items:center; justify-content:center; border:2px solid #fff; }
        .av { width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--ink2),var(--blue2));
              display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700;
              border:2px solid var(--s200); }
        .btn-logout { padding:6px 14px; border-radius:7px; border:1px solid var(--s200);
                      background:var(--white); font-family:'DM Sans',sans-serif; font-size:12px;
                      font-weight:600; color:var(--s600); cursor:pointer; transition:all .18s; }
        .btn-logout:hover { background:var(--s100); }

        /* ── Sidebar ─────────────────────────────────────────────── */
        .sidebar { background:linear-gradient(180deg,var(--ink) 0%,#0d1e40 100%);
                   padding:22px 0; display:flex; flex-direction:column; overflow-y:auto; }
        .sb-g { padding:0 14px; margin-bottom:26px; }
        .sb-lbl { font-size:9.5px; font-weight:700; letter-spacing:.14em; text-transform:uppercase;
                  color:rgba(255,255,255,.22); padding:0 10px; margin-bottom:10px; display:block; }
        .sb-a { display:flex; align-items:center; gap:11px; padding:9px 12px; border-radius:9px;
                color:rgba(255,255,255,.52); font-size:13px; font-weight:500;
                text-decoration:none; transition:all .15s; margin-bottom:3px; }
        .sb-a:hover { background:rgba(255,255,255,.07); color:rgba(255,255,255,.9); }
        .sb-a.active { background:linear-gradient(90deg,rgba(37,99,235,.8),rgba(59,130,246,.3));
                       color:#fff; box-shadow:inset 3px 0 0 var(--blue2); }
        .sb-ic { font-size:15px; width:20px; text-align:center; flex-shrink:0; }
        .sb-pill { margin-left:auto; background:var(--rose); color:#fff; font-size:10px;
                   font-weight:700; padding:1px 7px; border-radius:20px; }
        .sb-ft { margin-top:auto; padding:14px; border-top:1px solid rgba(255,255,255,.06); }
        .sb-usr { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:9px; }
        .sb-un { color:#fff; font-size:12px; font-weight:600; }
        .sb-us { color:rgba(255,255,255,.32); font-size:11px; }

        /* ── Main content ────────────────────────────────────────── */
        .main { padding:30px 34px; overflow-y:auto; background:var(--s50); }
        .pg-hd { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:28px; }
        .pg-title { font-size:24px; font-weight:800; color:var(--ink); letter-spacing:-.02em; margin-bottom:4px; }
        .pg-sub { font-size:13px; color:var(--s500); }

        /* ── Boutons ─────────────────────────────────────────────── */
        .btn-sb { display:inline-flex; align-items:center; gap:7px; padding:9px 18px; border-radius:9px;
                  font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600;
                  cursor:pointer; border:none; transition:all .18s; text-decoration:none; white-space:nowrap; }
        .btn-p { background:linear-gradient(135deg,var(--blue),var(--blue2)); color:#fff;
                 box-shadow:0 3px 10px rgba(37,99,235,.35); }
        .btn-p:hover { box-shadow:0 5px 18px rgba(37,99,235,.45); transform:translateY(-1px); }
        .btn-g { background:transparent; color:var(--s600); border:1.5px solid var(--s200); }
        .btn-g:hover { background:var(--s100); }
        .btn-warn { background:linear-gradient(135deg,#f59e0b,#fbbf24); color:#fff; }
        .btn-danger { background:linear-gradient(135deg,var(--rose),var(--rose2)); color:#fff; }
        .btn-xs { padding:5px 11px; font-size:12px; border-radius:7px; }

        /* ── Cartes ──────────────────────────────────────────────── */
        .card-sb { background:var(--white); border-radius:var(--r2); box-shadow:var(--sh);
                   border:1px solid var(--s100); overflow:hidden; margin-bottom:22px; }
        .card-hd { padding:18px 22px; border-bottom:1px solid var(--s100);
                   display:flex; align-items:center; justify-content:space-between; gap:16px; }
        .card-title { font-family:'Syne',sans-serif; font-size:14px; font-weight:700; color:var(--ink); }
        .card-sub { font-size:12px; color:var(--s400); }

        /* ── Table ───────────────────────────────────────────────── */
        .tbar { padding:14px 22px; display:flex; gap:10px; align-items:center;
                border-bottom:1px solid var(--s100); flex-wrap:wrap; background:var(--s50); }
        .t-search { flex:1; min-width:200px; padding:8px 13px; border-radius:9px;
                    border:1.5px solid var(--s200); font-family:'DM Sans',sans-serif;
                    font-size:13px; outline:none; background:var(--white); }
        .t-search:focus { border-color:var(--blue2); box-shadow:0 0 0 3px rgba(59,130,246,.1); }
        .t-sel { padding:8px 11px; border-radius:9px; border:1.5px solid var(--s200);
                 font-family:'DM Sans',sans-serif; font-size:12px; color:var(--s700);
                 background:var(--white); outline:none; cursor:pointer; }
        table { width:100%; border-collapse:collapse; table-layout:auto; }
        thead th { padding:11px 18px; background:var(--s50); font-size:11px; font-weight:700;
                   letter-spacing:.07em; text-transform:uppercase; color:var(--s400);
                   text-align:left; border-bottom:2px solid var(--s100); word-break:break-word; }
        tbody td { padding:13px 18px; border-bottom:1px solid var(--s50); font-size:13px; word-break:break-word; }
        tbody tr:last-child td { border-bottom:none; }
        tbody tr:hover { background:#fafbff; }
        .td-name { font-weight:600; color:var(--ink); }
        .td-sub { font-size:11px; color:var(--s400); margin-top:2px; }
        .td-mono { font-family:'JetBrains Mono',monospace; font-size:12px; color:var(--s500); }
        .td-act { display:flex; gap:6px; align-items:center; flex-wrap:wrap; }

        /* ── Badges ──────────────────────────────────────────────── */
        .bdg { display:inline-flex; align-items:center; gap:4px; padding:3px 10px;
               border-radius:20px; font-size:11px; font-weight:700; letter-spacing:.02em; white-space:nowrap; }
        .bg-green  { background:#dcfce7; color:#15803d; }
        .bg-red    { background:#fee2e2; color:#b91c1c; }
        .bg-amber  { background:#fef3c7; color:#92400e; }
        .bg-blue   { background:var(--blue-lt); color:#1e40af; }
        .bg-violet { background:var(--violet-lt); color:#5b21b6; }
        .bg-teal   { background:var(--teal-lt); color:#0f766e; }
        .bg-slate  { background:var(--s100); color:var(--s600); }
        .ctag { display:inline-flex; align-items:center; padding:4px 10px; border-radius:6px;
                font-size:11px; font-weight:700; font-family:'JetBrains Mono',monospace;
                background:linear-gradient(135deg,var(--blue-lt),#dbeafe); color:var(--blue-dk);
                border:1px solid #bfdbfe; }

        /* ── Formulaires ─────────────────────────────────────────── */
        .fw { padding:22px; }
        .fg2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .fg3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; }
        .fr { display:flex; flex-direction:column; gap:6px; }
        .fr.sp { grid-column:1/-1; }
        .flbl { font-size:12px; font-weight:600; color:var(--s700); }
        .flbl i { color:var(--rose); font-style:normal; margin-left:2px; }
        .fi,.fse,.fta { padding:9px 13px; border-radius:9px; border:1.5px solid var(--s200);
                        font-family:'DM Sans',sans-serif; font-size:13px; color:var(--ink);
                        outline:none; transition:border .15s,box-shadow .15s; background:var(--white); width:100%; }
        .fi:focus,.fse:focus,.fta:focus { border-color:var(--blue2); box-shadow:0 0 0 3px rgba(59,130,246,.1); }
        .fi.is-invalid,.fse.is-invalid,.fta.is-invalid { border-color:var(--rose); }
        .fta { resize:vertical; min-height:84px; }
        .fhint { font-size:11px; color:var(--s400); }
        .fft { padding:14px 22px; border-top:1px solid var(--s100); display:flex;
               justify-content:flex-end; gap:10px; background:var(--s50); }

        /* ── Pagination ──────────────────────────────────────────── */
        .pgn { padding:14px 22px; display:flex; align-items:center; justify-content:space-between;
               border-top:1px solid var(--s100); background:var(--s50); }
        .pgn-i { font-size:12px; color:var(--s400); }

        /* ── Banner ──────────────────────────────────────────────── */
        .banner { border-radius:var(--r2); padding:22px 28px; display:flex; align-items:center;
                  gap:20px; margin-bottom:26px; position:relative; overflow:hidden; box-shadow:var(--sh2); }
        .banner::before { content:''; position:absolute; border-radius:50%;
                          background:rgba(255,255,255,.07); width:200px; height:200px; top:-70px; right:-50px; }
        .b-blue   { background:linear-gradient(135deg,#1e3a8a,#2563eb); }
        .b-violet { background:linear-gradient(135deg,#4c1d95,#7c3aed); }
        .b-teal   { background:linear-gradient(135deg,#134e4a,#0d9488); }
        .b-emerald{ background:linear-gradient(135deg,#064e3b,#059669); }
        .b-amber  { background:linear-gradient(135deg,#78350f,#d97706); }
        .b-slate  { background:linear-gradient(135deg,#1e3a5f,#334155); }
        .b-ico { font-size:38px; flex-shrink:0; position:relative; z-index:1; display:flex; align-items:center; }
        .b-ico i { font-size:38px; color:rgba(255,255,255,.85); }
        .b-txt { position:relative; z-index:1; }
        .b-txt h2 { color:#fff; font-size:19px; margin-bottom:3px; }
        .b-txt p { color:rgba(255,255,255,.6); font-size:12px; }
        .b-stat { margin-left:auto; text-align:right; position:relative; z-index:1; }
        .b-val { font-family:'Syne',sans-serif; font-size:42px; font-weight:800; color:#fff; line-height:1; }
        .b-lbl { font-size:11px; color:rgba(255,255,255,.55); margin-top:2px; }

        /* ── Stat cards ──────────────────────────────────────────── */
        .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:28px; }
        .sc { border-radius:var(--r2); padding:22px 22px 18px; position:relative; overflow:hidden;
              box-shadow:var(--sh2); transition:transform .2s,box-shadow .2s; }
        .sc:hover { transform:translateY(-3px); box-shadow:0 12px 40px rgba(11,22,40,.16); }
        .sc-blue   { background:linear-gradient(135deg,#1e40af 0%,#3b82f6 100%); }
        .sc-violet { background:linear-gradient(135deg,#5b21b6 0%,#8b5cf6 100%); }
        .sc-teal   { background:linear-gradient(135deg,#0f766e 0%,#14b8a6 100%); }
        .sc-rose   { background:linear-gradient(135deg,#9f1239 0%,#f43f5e 100%); }
        .sc::before { content:''; position:absolute; border-radius:50%;
                      background:rgba(255,255,255,.08); width:120px; height:120px; top:-30px; right:-30px; }
        .sc-ico { font-size:24px; margin-bottom:14px; display:flex; align-items:center; position:relative; z-index:1; }
        .sc-ico i { font-size:24px; color:rgba(255,255,255,.85); }
        .sc-val { font-family:'Syne',sans-serif; font-size:38px; font-weight:800; color:#fff;
                  line-height:1; margin-bottom:6px; position:relative; z-index:1; }
        .sc-lbl { font-size:12px; color:rgba(255,255,255,.75); font-weight:500; position:relative; z-index:1; }
        .sc-note { font-size:11px; color:rgba(255,255,255,.5); margin-top:4px; position:relative; z-index:1; }

        /* ── Alertes ─────────────────────────────────────────────── */
        .alert-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; margin-bottom:24px; }
        .ac { border-radius:var(--r2); overflow:hidden; box-shadow:var(--sh);
              transition:transform .18s,box-shadow .18s; border:1px solid transparent; }
        .ac:hover { transform:translateY(-3px); box-shadow:var(--sh2); }
        .ac-red   { border-color:#fecaca; }
        .ac-amber { border-color:#fde68a; }
        .ac-green { border-color:#a7f3d0; }
        .ac-top { padding:18px 20px; display:flex; gap:14px; align-items:center; }
        .ac-top-r { background:linear-gradient(135deg,#fef2f2,#fee2e2); }
        .ac-top-a { background:linear-gradient(135deg,#fffbeb,#fef3c7); }
        .ac-top-g { background:linear-gradient(135deg,#f0fdf4,#dcfce7); }
        .ac-ico { width:48px; height:48px; border-radius:12px; display:flex; align-items:center;
                  justify-content:center; font-size:22px; flex-shrink:0; }
        .ic-r { background:#fee2e2; } .ic-a { background:#fef3c7; } .ic-g { background:#dcfce7; }
        .ac-cat { font-family:'Syne',sans-serif; font-size:14px; font-weight:700; color:var(--ink); }
        .ac-code { font-family:'JetBrains Mono',monospace; font-size:11px; color:var(--s500); margin-top:2px; }
        .ac-badge { margin-left:auto; }
        .ac-bot { padding:14px 20px; background:var(--white); }
        .ac-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
        .ac-lbl { font-size:11px; color:var(--s500); }
        .ac-val { font-size:15px; font-weight:800; font-family:'Syne',sans-serif; }
        .v-r { color:var(--rose); } .v-a { color:var(--amber); } .v-g { color:var(--emerald); }
        .bar { height:6px; border-radius:20px; background:var(--s200); overflow:hidden; margin-top:4px; }
        .bar-f { height:100%; border-radius:20px; }
        .bf-r { background:linear-gradient(90deg,var(--rose),var(--rose2)); }
        .bf-a { background:linear-gradient(90deg,var(--amber),var(--amber2)); }
        .bf-g { background:linear-gradient(90deg,var(--emerald),var(--emerald2)); }

        /* ── Timeline ────────────────────────────────────────────── */
        .tl { padding:18px 22px; display:flex; flex-direction:column; }
        .tl-r { display:flex; gap:14px; padding-bottom:18px; position:relative; }
        .tl-ln { position:absolute; left:4px; top:12px; bottom:0; width:2px; background:var(--s100); }
        .tl-r:last-child .tl-ln { display:none; }
        .tl-d { width:10px; height:10px; border-radius:50%; flex-shrink:0; margin-top:5px; position:relative; z-index:1; }
        .d-bl { background:var(--blue2); box-shadow:0 0 0 3px rgba(59,130,246,.2); }
        .tl-b { flex:1; }
        .tl-t { font-size:13px; font-weight:600; color:var(--ink); }
        .tl-s { font-size:11px; color:var(--s400); margin-top:2px; }

        /* ── Alerts flash ────────────────────────────────────────── */
        .flash { padding:12px 18px; border-radius:10px; font-size:13px; font-weight:500;
                 margin-bottom:18px; display:flex; align-items:center; gap:10px; }
        .flash-ok  { background:var(--emerald-lt); color:#065f46; border:1px solid #a7f3d0; }
        .flash-err { background:var(--rose-lt); color:#9f1239; border:1px solid #fecaca; }

        /* ── Responsive ──────────────────────────────────────────── */
        @media (max-width: 900px) {
            .shell { grid-template-columns:1fr; }
            .sidebar { display:none; }
            .stats { grid-template-columns:1fr 1fr; }
            .alert-grid { grid-template-columns:1fr 1fr; }
        }

        /* TopNav responsive - adaptable à la taille */
        @media (max-width: 1200px) {
            .topnav { flex-wrap:wrap; padding:0 12px; gap:2px; }
            .tnav-link { padding:0 10px; font-size:10px; height:38px; }
            .tnav-link .tnav-ic { font-size:10px; }
        }

        @media (max-width: 768px) {
            .topnav { flex-wrap:wrap; padding:0 8px; gap:0; }
            .tnav-link { padding:0 8px; font-size:9px; height:36px; flex:1 1 auto; min-width:auto; }
            .tnav-link .tnav-ic { font-size:9px; }
            .tnav-sep { display:none; }
            /* TopBar responsive */
            .topbar { padding:0 14px; gap:10px; }
            .brand { gap:8px; }
            .bm { width:30px; height:30px; font-size:11px; }
            .bn { font-size:13px; }
            .tb-crumb { font-size:11px; }
            .tb-end { gap:10px; }
            .notif-btn { width:30px; height:30px; font-size:13px; }
            .av { width:30px; height:30px; font-size:9px; }
            /* Main content responsive */
            .main { padding:20px 16px; }
            .pg-title { font-size:20px; }
            /* Table responsive */
            .tbar { padding:12px 16px; gap:8px; }
            .t-search { min-width:160px; padding:7px 11px; font-size:12px; }
            thead th { padding:9px 12px; font-size:10px; }
            tbody td { padding:11px 12px; font-size:12px; }
            .td-sub { font-size:10px; }
            .td-mono { font-size:11px; }
            .td-act { gap:4px; }
        }

        @media (max-width: 480px) {
            .topnav { flex-wrap:wrap; padding:0 6px; height:auto; }
            .tnav-link { 
                padding:6px 6px; 
                font-size:8px; 
                height:32px; 
                flex:1 1 auto; 
                min-width:auto;
                line-height:1;
                display:flex;
                align-items:center;
                justify-content:center;
                gap:2px;
            }
            .tnav-link .tnav-ic { font-size:8px; }
            .tnav-sep { display:none; }
            /* TopBar responsive */
            .topbar { padding:0 12px; gap:8px; }
            .brand { gap:6px; }
            .bm { width:28px; height:28px; font-size:10px; }
            .bn { font-size:12px; }
            .tb-crumb { display:none; }
            .tb-end { gap:8px; }
            .notif-btn { width:28px; height:28px; font-size:12px; }
            .av { width:28px; height:28px; font-size:8px; }
            /* Main content responsive */
            .main { padding:16px 12px; }
            .pg-hd { margin-bottom:16px; }
            .pg-title { font-size:18px; }
            /* Table responsive */
            .tbar { padding:10px 12px; gap:6px; flex-direction:column; }
            .t-search { width:100%; min-width:auto; padding:6px 10px; font-size:11px; }
            .t-sel { width:auto; font-size:11px; }
            thead th { padding:8px 10px; font-size:9px; }
            tbody td { padding:10px 10px; font-size:11px; }
            .td-name { font-size:12px; }
            .td-sub { font-size:9px; }
            .td-mono { font-size:10px; }
            .td-act { gap:3px; }
        }
    </style>
</head>
<body>

<div class="shell">

    {{-- Calcul alertes (disponible partout dans le layout) --}}
    @php $nbAlertes = \App\Models\Category::with('articles.attribution')->get()->filter(fn($c) => $c->estEnAlerte())->count(); @endphp

    {{-- TOPNAV (barre sombre) ───────────────────────────────────────── --}}
    <nav class="topnav">
        <a href="{{ route('dashboard') }}"
           class="tnav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-grid-1x2-fill"></i></span> Dashboard
        </a>
        <div class="tnav-sep"></div>
        <a href="{{ route('categories.index') }}"
           class="tnav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-folder2-open"></i></span> Catégories
        </a>
        <a href="{{ route('articles.index') }}"
           class="tnav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-box-seam-fill"></i></span> Articles
        </a>
        <a href="{{ route('employes.index') }}"
           class="tnav-link {{ request()->routeIs('employes.*') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-people-fill"></i></span> Employés
        </a>
        <a href="{{ route('attributions.index') }}"
           class="tnav-link {{ request()->routeIs('attributions.*') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-link-45deg"></i></span> Attributions
        </a>
        <div class="tnav-sep"></div>
        <a href="{{ route('alertes.index') }}"
           class="tnav-link {{ request()->routeIs('alertes.*') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-bell-fill"></i></span> Alertes
            @if($nbAlertes > 0)
                <span style="background:var(--rose);color:#fff;font-size:9px;font-weight:700;
                             padding:1px 6px;border-radius:20px;margin-left:2px;">{{ $nbAlertes }}</span>
            @endif
        </a>
        <a href="{{ route('historique.index') }}"
           class="tnav-link {{ request()->routeIs('historique.*') ? 'active' : '' }}">
            <span class="tnav-ic"><i class="bi bi-clock-history"></i></span> Historique
        </a>
    </nav>

    {{-- TOPBAR ──────────────────────────────────────────────────────── --}}
    <div class="topbar">
        <a href="{{ route('dashboard') }}" class="brand">
            <div class="bm">SB</div>
            <div class="bn">Stock<em>Bureau</em></div>
        </a>
        <div class="tb-mid"></div>
        <div class="tb-crumb">
            <b>@yield('crumb', 'Tableau de bord')</b>
        </div>

        <div class="tb-end">
            {{-- Badge alertes --}}
            <a href="{{ route('alertes.index') }}" class="notif-btn">
                <i class="bi bi-bell-fill"></i>
                @if($nbAlertes > 0)
                    <div class="nb">{{ $nbAlertes }}</div>
                @endif
            </a>

            <div style="font-size:12px;text-align:right">
                <div style="font-weight:600;color:var(--s700)">{{ auth()->user()->name }}</div>
                <div style="color:var(--s400)">Administrateur</div>
            </div>
            <div class="av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>

    {{-- SIDEBAR ─────────────────────────────────────────────────────── --}}
    <div class="sidebar">
        <div class="sb-g">
            <span class="sb-lbl">Navigation</span>
            <a href="{{ route('dashboard') }}"
               class="sb-a {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-grid-1x2-fill"></i></span>Tableau de bord
            </a>
            <a href="{{ route('articles.index') }}"
               class="sb-a {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-box-seam-fill"></i></span>Articles
            </a>
            <a href="{{ route('categories.index') }}"
               class="sb-a {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-folder2-open"></i></span>Catégories
            </a>
            <a href="{{ route('employes.index') }}"
               class="sb-a {{ request()->routeIs('employes.*') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-people-fill"></i></span>Employés
            </a>
            <a href="{{ route('attributions.index') }}"
               class="sb-a {{ request()->routeIs('attributions.*') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-link-45deg"></i></span>Attributions
            </a>
        </div>

        <div class="sb-g">
            <span class="sb-lbl">Suivi</span>
            <a href="{{ route('alertes.index') }}"
               class="sb-a {{ request()->routeIs('alertes.*') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-bell-fill"></i></span>Alertes
                @if($nbAlertes > 0)
                    <span class="sb-pill">{{ $nbAlertes }}</span>
                @endif
            </a>
            <a href="{{ route('historique.index') }}"
               class="sb-a {{ request()->routeIs('historique.*') ? 'active' : '' }}">
                <span class="sb-ic"><i class="bi bi-clock-history"></i></span>Historique
            </a>
        </div>

        <div class="sb-ft">
            <div class="sb-usr">
                <div class="av" style="flex-shrink:0">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="sb-un">{{ auth()->user()->name }}</div>
                    <div class="sb-us">{{ auth()->user()->email }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN ────────────────────────────────────────────────────────── --}}
    <div class="main">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="flash flash-ok">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flash flash-err">
                <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
{{-- <script>
    document.querySelectorAll('.sb-a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault(); // bloque la navigation
            // retire active de tous
            document.querySelectorAll('.sb-a').forEach(l => l.classList.remove('active'));
            // met active sur celui cliqué
            this.classList.add('active');
        });
    });
</script> --}}
</body>
</html>