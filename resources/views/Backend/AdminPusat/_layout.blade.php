<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Admin Pusat') · SMB Integrated</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Admin_Dashboard/dist/css/adminlte.css') }}">
    <!-- Font Awesome: icon font for Admin Pusat navigation, actions, and dashboard cards -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
    <style>
        :root{--navy:#202124;--navy-2:#303236;--green:#252629;--gold:#8b9290;--ink:#202124;--muted:#73777d;--canvas:#f5f5f5;--surface:#fff;--surface-soft:#f8f8f8;--line:#e7e7e7;--shadow:0 12px 35px rgba(0,0,0,.055)}
        body[data-theme='dark']{--ink:#f5f5f5;--muted:#b8b8b8;--canvas:#050505;--surface:#101010;--surface-soft:#181818;--line:#292929;--shadow:0 12px 35px rgba(0,0,0,.45)}
        body[data-theme='dark'] .app-header,body[data-theme='dark'] .app-footer{background:var(--surface)!important;color:var(--muted)!important;border-color:var(--line)!important}body[data-theme='dark'] .topbar-title,body[data-theme='dark'] .app-footer strong{color:var(--ink)!important}body[data-theme='dark'] .btn-logout,body[data-theme='dark'] .appearance-trigger{background:var(--surface-soft);color:var(--ink);border-color:var(--line)}body[data-theme='dark'] .app-main{background:var(--canvas)!important}body[data-theme='dark'] .app-content .card,body[data-theme='dark'] .app-content .management-card,body[data-theme='dark'] .app-content .card-header,body[data-theme='dark'] .app-content .card-footer{background:var(--surface)!important;color:var(--ink)!important;border-color:var(--line)!important}body[data-theme='dark'] .app-content .table{color:var(--ink)}body[data-theme='dark'] .app-content .table thead th{background:var(--surface-soft)!important;color:#a8b9ae!important;border-color:var(--line)!important}body[data-theme='dark'] .app-content .table td{border-color:var(--line)!important}body[data-theme='dark'] .app-content input,body[data-theme='dark'] .app-content select,body[data-theme='dark'] .app-content textarea{background:var(--surface-soft);color:var(--ink);border-color:var(--line)}body[data-theme='dark'] .app-content .text-muted{color:var(--muted)!important}body[data-theme='dark'] .app-content .management-card{box-shadow:var(--shadow)}
        *{box-sizing:border-box}html,body{max-width:100%;overflow-x:hidden}body{font-family:'DM Sans',sans-serif;background:var(--canvas);color:var(--ink)}.app-wrapper{min-height:100vh;position:relative}
        .app-sidebar{left:0!important;width:264px!important;min-width:264px!important;background:linear-gradient(165deg,#142b27 0%,#19372f 58%,#10251f 100%)!important;box-shadow:8px 0 30px rgba(18,43,35,.08)!important}
        .sidebar-brand{height:78px!important;border-bottom:1px solid rgba(255,255,255,.09);display:flex;align-items:center;padding:0 22px!important}
        .brand-link{display:flex;align-items:center;gap:12px;text-decoration:none!important;border:0!important;color:#fff!important}
        .brand-mark{height:38px;width:38px;border-radius:12px;background:linear-gradient(145deg,#e4c27d,#b98b43);display:grid;place-items:center;color:#18372e;font-size:17px;box-shadow:0 5px 16px rgba(0,0,0,.18)}
        .brand-copy{display:flex;flex-direction:column;line-height:1.15}.brand-copy strong{font:800 12px 'Manrope',sans-serif;letter-spacing:1.1px}.brand-copy small{font-size:10px;color:#a9beb4;letter-spacing:1.4px;margin-top:5px}
        .sidebar-wrapper{padding:17px 13px 24px}.sidebar-section{font-size:9px;font-weight:800;letter-spacing:1.5px;color:#78958a;padding:19px 12px 8px}
        .sidebar-menu .nav-link{display:flex;align-items:center;gap:12px;margin:3px 0;padding:11px 12px;border-radius:10px;color:#c1d0c9!important;font-size:12px;font-weight:600;transition:.2s}
        .sidebar-menu .nav-link .nav-icon{width:18px;margin:0!important;font-size:14px;color:#8da99d}.sidebar-menu .nav-link:hover{background:rgba(255,255,255,.07);color:#fff!important}
        .sidebar-menu .nav-link.active{background:linear-gradient(100deg,rgba(214,173,98,.22),rgba(214,173,98,.08));color:#f5d99e!important;box-shadow:inset 3px 0 var(--gold)}
        .sidebar-menu .nav-link.active .nav-icon{color:var(--gold)}
        .app-header{height:78px;margin-left:264px!important;width:calc(100% - 264px)!important;padding:0 30px!important;background:rgba(255,255,255,.94)!important;border-bottom:1px solid transparent;box-shadow:none!important}
        .topbar-kicker{font-size:10px;text-transform:uppercase;letter-spacing:1.4px;color:#8a9992;font-weight:700}.topbar-title{font:800 15px 'Manrope',sans-serif;color:var(--ink)}
        .topbar-user{display:flex;align-items:center;gap:10px;padding-left:20px;border-left:1px solid var(--line)}.user-avatar{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:#e7efe9;color:var(--green);font-weight:800}
        .app-main{margin-left:264px!important;width:calc(100% - 264px)!important;min-width:0;min-height:calc(100vh - 126px);background:var(--canvas)}.app-content{padding:24px 30px 36px!important}.app-footer{margin-left:264px!important;width:calc(100% - 264px)!important;background:#fff;border-top:1px solid var(--line);padding:17px 30px;color:#8a9892;font-size:11px}.app-footer strong{color:#52645c}
        .btn-logout{border:1px solid var(--line);border-radius:9px;padding:8px 12px;background:#fff;color:#61716a;font-size:11px;font-weight:700}.btn-logout:hover{background:#f5f8f6;color:#18372e}
        .alert{border:0;border-radius:12px;box-shadow:0 5px 18px rgba(25,50,40,.05)}
        .appearance-trigger{height:38px;width:38px;border:1px solid var(--line);border-radius:11px;background:#fff;color:#526b5d;display:grid;place-items:center;transition:.2s}.appearance-trigger:hover{transform:translateY(-1px);box-shadow:0 5px 14px rgba(20,50,35,.1)}
        .appearance-backdrop{position:fixed;inset:0;background:rgba(8,20,15,.25);z-index:1090;opacity:0;visibility:hidden;transition:.25s}.appearance-backdrop.open{opacity:1;visibility:visible}
        .appearance-panel{position:fixed;right:0;top:0;height:100vh;width:min(370px,92vw);z-index:1100;background:var(--surface);color:var(--ink);box-shadow:-20px 0 60px rgba(0,0,0,.16);padding:26px;transform:translateX(105%);transition:transform .28s ease;overflow-y:auto}.appearance-panel.open{transform:translateX(0)}
        .appearance-head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:28px}.appearance-head h3{font:800 18px 'Manrope',sans-serif;margin:0 0 5px}.appearance-head p{font-size:11px;color:var(--muted);margin:0}.appearance-close{border:0;background:transparent;color:var(--muted);font-size:18px}
        .setting-label{font-size:12px;font-weight:800;margin:22px 0 10px}.setting-help{font-size:10px;color:var(--muted);margin-top:-5px;margin-bottom:12px}.theme-options{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.theme-option{border:1px solid var(--line);background:var(--surface-soft);border-radius:11px;padding:12px 6px;color:var(--ink);font-size:10px;font-weight:700}.theme-option i{display:block;font-size:16px;margin-bottom:7px}.theme-option.active{border-color:#6d9b7b;box-shadow:0 0 0 2px rgba(77,133,91,.13);color:var(--green)}body[data-theme='dark'] .theme-option.active{color:#a7d4b3}
        .accent-options{display:flex;gap:10px;flex-wrap:wrap}.accent-swatch{width:29px;height:29px;border-radius:50%;border:3px solid var(--surface);outline:1px solid var(--line);cursor:pointer}.accent-swatch.active{outline:2px solid var(--ink)}.accent-green{background:#28634f}.accent-blue{background:#2865a8}.accent-violet{background:#7256a5}.accent-teal{background:#168477}.accent-amber{background:#b77a28}
        .setting-row{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:13px 0;border-bottom:1px solid var(--line);font-size:11px;font-weight:700}.setting-row small{display:block;color:var(--muted);font-weight:400;margin-top:3px}
        .setting-switch{appearance:none;width:39px;height:22px;border-radius:20px;background:#c5d0c8;position:relative;cursor:pointer;transition:.2s;flex:0 0 auto}.setting-switch:checked{background:var(--green)}.setting-switch:after{content:'';position:absolute;width:16px;height:16px;border-radius:50%;background:#fff;left:3px;top:3px;transition:.2s;box-shadow:0 1px 4px #0002}.setting-switch:checked:after{transform:translateX(17px)}
        .sidebar-colors{gap:12px;margin:14px 0 24px}.sidebar-colors .accent-swatch{width:24px;height:24px;border:2px solid var(--surface);outline:1px solid transparent}.sidebar-colors .accent-swatch.active{outline:2px solid var(--ink)}
        .sidenav-options{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:13px 0 22px}.sidenav-option{border:1px solid var(--line);border-radius:9px;background:var(--surface);color:var(--ink);padding:11px 4px;font-size:11px;font-weight:700}.sidenav-option.active{background:#252629;border-color:#252629;color:#fff;box-shadow:0 4px 12px rgba(0,0,0,.16)}
        body[data-sidebar-type="dark"] .app-sidebar{background:var(--sidebar-color,#252629)!important}
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link{color:rgba(255,255,255,.82)!important}
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link .nav-icon{color:rgba(255,255,255,.7)!important}
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link.active{background:rgba(255,255,255,.2)!important;color:#fff!important;box-shadow:inset 3px 0 rgba(255,255,255,.9)}
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link.active .nav-icon{color:#fff!important}
        body[data-sidebar-type="dark"] .app-sidebar .brand-link,body[data-sidebar-type="dark"] .app-sidebar .brand-copy strong{color:#fff!important}
        body[data-sidebar-type="dark"] .app-sidebar .brand-copy small,body[data-sidebar-type="dark"] .app-sidebar .sidebar-section{color:rgba(255,255,255,.68)!important}
        body[data-sidebar-type="transparent"] .app-sidebar{background:var(--canvas)!important;border-right:1px solid var(--line)!important;box-shadow:none!important}
        body[data-sidebar-type="transparent"] .app-sidebar .brand-link,body[data-sidebar-type="transparent"] .app-sidebar .brand-copy strong,body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link{color:var(--ink)!important}
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-section{color:var(--muted)!important}
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link.active{background:#252629!important;color:#fff!important}
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link.active *{color:#fff!important}
        body[data-sidebar-type="white"] .app-sidebar{background:#fff!important;border-right:1px solid #e7e7e7!important;box-shadow:4px 0 24px rgba(0,0,0,.04)!important}
        body[data-sidebar-type="white"] .app-sidebar .brand-link,body[data-sidebar-type="white"] .app-sidebar .brand-copy strong,body[data-sidebar-type="white"] .app-sidebar .sidebar-menu .nav-link{color:#171717!important}
        body[data-sidebar-type="white"] .app-sidebar .sidebar-section{color:#777!important}
        body[data-sidebar-type="white"] .app-sidebar .sidebar-menu .nav-link.active{background:#252629!important;color:#fff!important}
        body[data-sidebar-type="white"] .app-sidebar .sidebar-menu .nav-link.active *{color:#fff!important}
        /* Fixed navbar becomes a floating Material-style surface; static navbar stays flush */
        body.navbar-fixed .app-header{position:sticky;top:12px;z-index:1030;margin:12px 22px 0!important;width:calc(100% - 44px)!important;height:68px!important;border:1px solid #e8e8e8!important;border-radius:15px!important;background:rgba(255,255,255,.96)!important;box-shadow:0 8px 26px rgba(0,0,0,.07)!important;backdrop-filter:blur(14px)}
        body:not(.navbar-fixed) .app-header{position:relative;top:auto;margin:0 0 0 264px!important;width:calc(100% - 264px)!important;height:78px!important;border-radius:0!important;border:0!important;border-bottom:1px solid transparent!important;box-shadow:none!important}
        body[data-theme="dark"].navbar-fixed .app-header{background:rgba(16,16,16,.97)!important;border-color:#303030!important;box-shadow:0 8px 26px rgba(0,0,0,.42)!important}
        body[data-theme="dark"]:not(.navbar-fixed) .app-header{background:#080808!important;border:0!important;box-shadow:none!important}
        @media(max-width:991.98px){.app-sidebar{width:240px!important;min-width:240px!important}.app-main,.app-footer{margin-left:240px!important;width:calc(100% - 240px)!important}.app-header{margin-left:240px!important;width:calc(100% - 240px)!important}body.navbar-fixed .app-header{margin:10px 12px 0!important;width:calc(100% - 24px)!important;top:10px;height:62px!important}}
        @media(max-width:575px){.app-sidebar{transform:translateX(-110%)}body.sidebar-open .app-sidebar{transform:translateX(0)}.app-main,.app-footer{margin-left:0!important;width:100%!important}.app-header{margin-left:0!important;width:100%!important}body.navbar-fixed .app-header{margin:8px 8px 0!important;width:calc(100% - 16px)!important;height:58px!important;padding:0 12px!important}}
        body[data-theme="dark"] .app-sidebar .sidebar-menu .nav-link{color:#e7e7e7!important}

        /* True black Material dark mode */
        body[data-theme="dark"],body[data-theme="dark"] .app-wrapper,body[data-theme="dark"] .app-main{background:#050505!important;color:#f5f5f5!important}
        body[data-theme="dark"] .app-header{background:#080808!important;color:#f5f5f5!important;border-bottom-color:transparent!important}
        body[data-theme="dark"].navbar-fixed .app-header{border-bottom:1px solid #303030!important;box-shadow:0 1px 0 rgba(255,255,255,.035)!important}
        body[data-theme="dark"] .app-footer{background:#080808!important;border-top-color:#292929!important;color:#bdbdbd!important}
        body[data-theme="dark"] .app-content .dashboard-intro{background:linear-gradient(115deg,#080808 0%,#151515 65%,#202020 100%)!important;border:1px solid #292929!important}
        body[data-theme="dark"] .app-content .metric-card,
        body[data-theme="dark"] .app-content .panel-card{background:#101010!important;border-color:#292929!important;box-shadow:0 5px 18px rgba(0,0,0,.35)!important}
        body[data-theme="dark"] .app-content .metric-label,
        body[data-theme="dark"] .app-content .metric-foot,
        body[data-theme="dark"] .app-content .section-sub,
        body[data-theme="dark"] .app-content .panel-caption,
        body[data-theme="dark"] .app-content .branch-code,
        body[data-theme="dark"] .app-content .activity-meta{color:#bdbdbd!important}
        body[data-theme="dark"] .app-content .metric-value,
        body[data-theme="dark"] .app-content .section-heading,
        body[data-theme="dark"] .app-content .panel-title,
        body[data-theme="dark"] .app-content .branch-name,
        body[data-theme="dark"] .app-content .activity-title{color:#f5f5f5!important}
        body[data-theme="dark"] .app-content .branch-table th{background:#171717!important;color:#d0d0d0!important;border-color:#303030!important}
        body[data-theme="dark"] .app-content .branch-table td{background:#101010!important;color:#e5e5e5!important;border-color:#292929!important}
        body[data-theme="dark"] .app-content .quick-link{background:#101010!important;border-color:#292929!important;color:#f5f5f5!important}
        body[data-theme="dark"] .app-content .quick-link strong{color:#f5f5f5!important}
        body[data-theme="dark"] .app-content .quick-link small{color:#bdbdbd!important}
        body[data-theme="dark"] .app-content .metric-icon,
        body[data-theme="dark"] .app-content .panel-icon,
        body[data-theme="dark"] .app-content .quick-icon,
        body[data-theme="dark"] .app-content .activity-dot{background:#242424!important;color:#f0f0f0!important}
        body[data-theme="dark"] .appearance-panel{background:#111!important;color:#f5f5f5!important;border-left:1px solid #303030}
        body[data-theme="dark"] .appearance-panel .setting-label,
        body[data-theme="dark"] .appearance-panel .appearance-head h3,
        body[data-theme="dark"] .appearance-panel .setting-row{color:#f5f5f5!important}
        body[data-theme="dark"] .appearance-panel .setting-help,
        body[data-theme="dark"] .appearance-panel .appearance-head p,
        body[data-theme="dark"] .appearance-panel .setting-row small{color:#bdbdbd!important}
        body[data-theme="dark"] .app-sidebar{background:#101010!important;border-right:1px solid #292929!important}
        body[data-theme="dark"] .app-sidebar .sidebar-menu .nav-link{color:#e5e5e5!important}
        body[data-theme="dark"] .app-sidebar .sidebar-menu .nav-link.active{background:#292929!important;color:#fff!important;box-shadow:inset 3px 0 #fff!important}
        body[data-theme="dark"] .app-sidebar .sidebar-section{color:#a5a5a5!important}
        body:not(.navbar-fixed) .app-header{border-bottom-color:transparent!important}
        body.navbar-fixed .app-header{border-bottom:1px solid #e5e5e5!important}
        body[data-theme="dark"].navbar-fixed .app-header{border-bottom-color:#303030!important}
        /* High-contrast typography for the default light workspace */
        body[data-theme="light"]{color:#111!important}
        body[data-theme="light"] .app-content,
        body[data-theme="light"] .app-content h1,
        body[data-theme="light"] .app-content h2,
        body[data-theme="light"] .app-content h3,
        body[data-theme="light"] .app-content h4,
        body[data-theme="light"] .app-content h5,
        body[data-theme="light"] .app-content p,
        body[data-theme="light"] .app-content label,
        body[data-theme="light"] .app-content td,
        body[data-theme="light"] .app-content th,
        body[data-theme="light"] .app-content span,
        body[data-theme="light"] .app-content small,
        body[data-theme="light"] .app-content a:not(.btn):not(.quick-link),
        body[data-theme="light"] .topbar-kicker,
        body[data-theme="light"] .topbar-title,
        body[data-theme="light"] .topbar-user,
        body[data-theme="light"] .topbar-user div,
        body[data-theme="light"] .app-footer,
        body[data-theme="light"] .app-footer strong{color:#111!important}
        body[data-theme="light"] .app-content .dashboard-intro,
        body[data-theme="light"] .app-content .dashboard-intro *,
        body[data-theme="light"] .app-content .dashboard-intro .intro-eyebrow,
        body[data-theme="light"] .app-content .dashboard-intro .intro-copy,
        body[data-theme="light"] .app-content .dashboard-intro .intro-date{color:#fff!important}
        body[data-theme="light"] .app-content .dashboard-intro .intro-eyebrow{color:#e4d2a7!important}
        body[data-theme="light"] .app-content .dashboard-intro .intro-copy{color:#f0f0f0!important}
        body[data-theme="light"] .app-content .dashboard-intro .intro-date{color:#fff!important}
        body[data-theme="light"] .app-content .metric-foot,
        body[data-theme="light"] .app-content .panel-caption,
        body[data-theme="light"] .app-content .section-sub,
        body[data-theme="light"] .app-content .activity-meta,
        body[data-theme="light"] .app-content .branch-code{color:#454545!important}
        body[data-theme="light"] .sidebar-section{color:#555!important}
        body[data-theme="light"] .sidebar-menu .nav-link{color:#171717!important}
        body[data-theme="light"] .sidebar-menu .nav-link .nav-icon{color:#555!important}
        body[data-theme="light"] .sidebar-menu .nav-link.active,
        body[data-theme="light"] .sidebar-menu .nav-link.active *{color:#fff!important}
        body[data-theme="light"] .brand-link,body[data-theme="light"] .brand-copy strong{color:#111!important}
        body[data-theme="light"] .brand-copy small{color:#555!important}
        /* Default appearance: clean Material-style light workspace */
        body[data-sidebar="light"] .app-sidebar{background:#fff!important;box-shadow:4px 0 24px rgba(20,35,28,.06)!important;border-right:1px solid #edf0ed}
        body[data-sidebar="light"] .sidebar-brand{border-bottom:1px solid #edf0ed}
        body[data-sidebar="light"] .brand-link{color:#27332d!important}
        body[data-sidebar="light"] .brand-copy small{color:#8a968f}
        body[data-sidebar="light"] .brand-mark{background:linear-gradient(145deg,#e8e8e8,#cfd1d2);color:#252629;box-shadow:none}
        body[data-sidebar="light"] .sidebar-section{color:#9aa59e}
        body[data-sidebar="light"] .sidebar-menu .nav-link{color:#5d6962!important}
        body[data-sidebar="light"] .sidebar-menu .nav-link .nav-icon{color:#8c9890}
        body[data-sidebar="light"] .sidebar-menu .nav-link:hover{background:#f1f4f1;color:#26332b!important}
        body[data-sidebar="light"] .sidebar-menu .nav-link.active{background:linear-gradient(105deg,#303236,#202226);color:#fff!important;box-shadow:0 5px 12px rgba(28,32,29,.15)}
        body[data-sidebar="light"] .sidebar-menu .nav-link.active .nav-icon{color:#fff}
        body[data-sidebar="light"] .app-sidebar .mt-4.mx-2{background:#f7f7f7!important;border-color:#e9e9e9!important}
        body[data-sidebar="light"] .app-sidebar .mt-4.mx-2 div{color:#73777d!important}
        body[data-sidebar="dark"] .app-sidebar{background:linear-gradient(165deg,#142b27 0%,#19372f 58%,#10251f 100%)!important}
        body[data-sidebar="dark"] .brand-link{color:#fff!important}
        body[data-sidebar="dark"] .sidebar-menu .nav-link{color:#c1d0c9!important}
        body[data-sidebar="dark"] .sidebar-menu .nav-link.active{background:linear-gradient(100deg,rgba(214,173,98,.22),rgba(214,173,98,.08));color:#f5d99e!important;box-shadow:inset 3px 0 var(--gold)}
        body.no-motion *,body.no-motion *:before,body.no-motion *:after{transition:none!important;animation:none!important}
        /* Material sidebar color behavior:
           Transparent = selected swatch colors only the active navigation item.
           Dark = selected swatch colors the sidebar surface (toned down) and active item. */
        body[data-sidebar-type="transparent"] .app-sidebar{background:var(--canvas)!important;border-right:1px solid var(--line)!important;box-shadow:none!important}
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link.active{background:var(--sidebar-color,#252629)!important;color:#fff!important;box-shadow:0 5px 14px color-mix(in srgb,var(--sidebar-color,#252629) 28%,transparent)!important}
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link.active *,
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link.active .nav-icon{color:#fff!important}
        body[data-sidebar-type="dark"] .app-sidebar{background:linear-gradient(155deg,color-mix(in srgb,var(--sidebar-color,#252629) 35%,#172033) 0%,color-mix(in srgb,var(--sidebar-color,#252629) 22%,#111827) 100%)!important;border-right:1px solid rgba(255,255,255,.08)!important}
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link.active{background:var(--sidebar-color,#252629)!important;color:#fff!important;box-shadow:0 5px 16px color-mix(in srgb,var(--sidebar-color,#252629) 30%,transparent)!important}
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link.active *,
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link.active .nav-icon{color:#fff!important}
        body[data-theme="dark"][data-sidebar-type="transparent"] .app-sidebar{background:#050505!important}
        body[data-theme="light"][data-sidebar-type="transparent"] .app-sidebar{background:#fff!important}
        /* Sidebar type is independent from workspace theme, matching Material UI configurator.
           Dark workspace + White sidenav must keep a genuinely white navigation rail. */
        body[data-sidebar-type="white"] .app-sidebar,
        body[data-theme="dark"][data-sidebar-type="white"] .app-sidebar{
            background:#fff!important;color:#202124!important;border-right:1px solid #e5e5e5!important;
            box-shadow:4px 0 24px rgba(0,0,0,.055)!important
        }
        body[data-sidebar-type="white"] .sidebar-brand,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-brand{border-bottom:1px solid #ededed!important}
        body[data-sidebar-type="white"] .brand-link,
        body[data-sidebar-type="white"] .brand-copy strong,
        body[data-theme="dark"][data-sidebar-type="white"] .brand-link,
        body[data-theme="dark"][data-sidebar-type="white"] .brand-copy strong{color:#202124!important}
        body[data-sidebar-type="white"] .brand-copy small,
        body[data-theme="dark"][data-sidebar-type="white"] .brand-copy small{color:#777!important}
        body[data-sidebar-type="white"] .brand-mark,
        body[data-theme="dark"][data-sidebar-type="white"] .brand-mark{background:#ededed!important;color:#303236!important;box-shadow:none!important}
        body[data-sidebar-type="white"] .sidebar-section,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-section{color:#929292!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-menu .nav-link{color:#343434!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link .nav-icon,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-menu .nav-link .nav-icon{color:#777!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link:hover,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-menu .nav-link:hover{background:#f1f1f1!important;color:#111!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link.active,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-menu .nav-link.active{background:#252629!important;color:#fff!important;box-shadow:0 5px 12px rgba(0,0,0,.14)!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link.active *,
        body[data-theme="dark"][data-sidebar-type="white"] .sidebar-menu .nav-link.active *{color:#fff!important}
        body[data-sidebar-type="white"] .app-sidebar .mt-4.mx-2,
        body[data-theme="dark"][data-sidebar-type="white"] .app-sidebar .mt-4.mx-2{background:#f7f7f7!important;border-color:#e9e9e9!important}
        body[data-sidebar-type="white"] .app-sidebar .mt-4.mx-2 div,
        body[data-theme="dark"][data-sidebar-type="white"] .app-sidebar .mt-4.mx-2 div{color:#666!important}
        body[data-sidebar-type="dark"] .app-sidebar{background:var(--sidebar-color,#252629)!important}
        body[data-sidebar-type="transparent"] .app-sidebar{background:var(--canvas)!important;border-right:1px solid var(--line)!important;box-shadow:none!important}
        body[data-theme="dark"][data-sidebar-type="transparent"] .app-sidebar{background:#050505!important;border-color:#292929!important}
        body[data-theme="dark"][data-sidebar-type="transparent"] .brand-link,
        body[data-theme="dark"][data-sidebar-type="transparent"] .brand-copy strong,
        body[data-theme="dark"][data-sidebar-type="transparent"] .sidebar-menu .nav-link{color:#f0f0f0!important}
        body[data-theme="dark"][data-sidebar-type="transparent"] .sidebar-section{color:#aaa!important}
        @media(max-width:575px){.topbar-kicker{display:none}.topbar-title{font-size:12px}.app-header{padding:0 12px!important}.appearance-trigger{height:34px;width:34px}.topbar-user{padding-left:9px}.app-header .ms-auto{gap:8px!important}}
        @media(max-width:991.98px){.app-header,.app-main,.app-footer{margin-left:0!important;width:auto!important;}.app-header{height:66px;padding:0 17px!important}.app-content{padding:18px 16px 28px!important}.app-sidebar{width:264px!important;transform:translateX(-264px);z-index:1050}.sidebar-open .app-sidebar{transform:translateX(0)}}
    
        /* Material Dashboard 3-inspired appearance system */
        :root{--md-accent:#252629;--md-accent-rgb:37,38,41}
        body[style*="--sidebar-color: #e91e63"]{--md-accent:#e91e63;--md-accent-rgb:233,30,99}
        body[style*="--sidebar-color: #03a9f4"]{--md-accent:#03a9f4;--md-accent-rgb:3,169,244}
        body[style*="--sidebar-color: #4caf50"]{--md-accent:#4caf50;--md-accent-rgb:76,175,80}
        body[style*="--sidebar-color: #ff9800"]{--md-accent:#ff9800;--md-accent-rgb:255,152,0}
        body[style*="--sidebar-color: #f44336"]{--md-accent:#f44336;--md-accent-rgb:244,67,54}
        .app-sidebar{background:#fff!important;border:1px solid #e7e7e7!important;border-radius:13px!important;box-shadow:0 4px 18px rgba(0,0,0,.045)!important;margin:8px 0 8px 8px!important;height:calc(100vh - 16px)!important;overflow:hidden}
        .sidebar-brand{border-bottom:1px solid #f0f0f0!important;padding:0 20px!important}
        .brand-mark{background:#f0f0f0!important;color:#303236!important;box-shadow:none!important;border-radius:10px!important}
        .brand-link,.brand-copy strong{color:#252629!important}.brand-copy small{color:#777!important}
        .sidebar-wrapper{height:calc(100% - 78px);overflow-y:auto;padding:14px 12px 20px!important}
        .sidebar-section{color:#999!important;font-size:9px!important;letter-spacing:1.25px!important;padding:18px 12px 7px!important}
        .sidebar-menu .nav-link{color:#555!important;border-radius:9px!important;margin:3px 0!important;padding:10px 12px!important;font-size:12px!important;font-weight:600!important}
        .sidebar-menu .nav-link .nav-icon{color:#858585!important}
        .sidebar-menu .nav-link:hover{background:#f3f3f3!important;color:#222!important}
        .sidebar-menu .nav-link.active{background:var(--md-accent)!important;color:#fff!important;box-shadow:0 4px 12px rgba(var(--md-accent-rgb),.22)!important}
        .sidebar-menu .nav-link.active .nav-icon,.sidebar-menu .nav-link.active *{color:#fff!important}
        /* Dark sidenav: charcoal surface with selected accent on active item */
        body[data-sidebar-type="dark"] .app-sidebar{background:linear-gradient(155deg,#34363b 0%,#25272b 100%)!important;border-color:#303236!important;box-shadow:5px 0 22px rgba(0,0,0,.10)!important}
        body[data-sidebar-type="dark"] .sidebar-brand{border-bottom-color:rgba(255,255,255,.08)!important}
        body[data-sidebar-type="dark"] .brand-mark{background:rgba(255,255,255,.12)!important;color:#fff!important}
        body[data-sidebar-type="dark"] .brand-link,body[data-sidebar-type="dark"] .brand-copy strong{color:#fff!important}
        body[data-sidebar-type="dark"] .brand-copy small,body[data-sidebar-type="dark"] .sidebar-section{color:rgba(255,255,255,.55)!important}
        body[data-sidebar-type="dark"] .sidebar-menu .nav-link{color:rgba(255,255,255,.82)!important}
        body[data-sidebar-type="dark"] .sidebar-menu .nav-link .nav-icon{color:rgba(255,255,255,.62)!important}
        body[data-sidebar-type="dark"] .sidebar-menu .nav-link:hover{background:rgba(255,255,255,.09)!important;color:#fff!important}
        body[data-sidebar-type="dark"] .sidebar-menu .nav-link.active{background:var(--md-accent)!important;color:#fff!important;box-shadow:0 5px 14px rgba(var(--md-accent-rgb),.25)!important}
        /* Transparent sidenav follows workspace surface; accent only marks current page */
        body[data-sidebar-type="transparent"] .app-sidebar{background:var(--canvas)!important;border-color:transparent!important;box-shadow:none!important}
        body[data-sidebar-type="transparent"] .sidebar-brand{border-bottom-color:var(--line)!important}
        body[data-sidebar-type="transparent"] .brand-mark{background:var(--surface-soft)!important;color:var(--ink)!important}
        body[data-sidebar-type="transparent"] .brand-link,body[data-sidebar-type="transparent"] .brand-copy strong,body[data-sidebar-type="transparent"] .sidebar-menu .nav-link{color:var(--ink)!important}
        body[data-sidebar-type="transparent"] .brand-copy small,body[data-sidebar-type="transparent"] .sidebar-section{color:var(--muted)!important}
        body[data-sidebar-type="transparent"] .sidebar-menu .nav-link .nav-icon{color:var(--muted)!important}
        body[data-sidebar-type="transparent"] .sidebar-menu .nav-link:hover{background:rgba(127,127,127,.10)!important}
        body[data-sidebar-type="transparent"] .sidebar-menu .nav-link.active{background:var(--md-accent)!important;color:#fff!important}
        /* White sidenav is independent of Light/Dark workspace */
        body[data-sidebar-type="white"] .app-sidebar{background:#fff!important;border-color:#e7e7e7!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link.active{background:var(--md-accent)!important;color:#fff!important}
        body[data-sidebar-type="white"] .sidebar-menu .nav-link.active *{color:#fff!important}
        /* Workspace surfaces and dashboard cards */
        .app-main{background:var(--canvas)!important}
        .app-content{padding:24px 26px 38px!important}
        .app-content .metric-card,.app-content .panel-card{border:1px solid var(--line)!important;border-radius:13px!important;background:var(--surface)!important;box-shadow:0 3px 12px rgba(0,0,0,.035)!important}
        .app-content .metric-card:hover{transform:translateY(-2px);box-shadow:0 9px 22px rgba(0,0,0,.07)!important}
        .app-content .panel-head{border-bottom-color:var(--line)!important}
        .app-content .quick-link{border-color:var(--line)!important;border-radius:10px!important}
        body[data-theme="dark"] .app-content .metric-card,body[data-theme="dark"] .app-content .panel-card{background:#1d1d1d!important;border-color:#2b2b2b!important}
        body[data-theme="dark"] .app-content .panel-head,body[data-theme="dark"] .app-content .activity-item{border-color:#303030!important}
        body[data-theme="dark"] .app-content .metric-label,body[data-theme="dark"] .app-content .metric-foot,body[data-theme="dark"] .app-content .panel-caption,body[data-theme="dark"] .app-content .branch-code,body[data-theme="dark"] .app-content .activity-meta{color:#aaa!important}
        body[data-theme="dark"] .app-content .metric-value,body[data-theme="dark"] .app-content .panel-title,body[data-theme="dark"] .app-content .branch-name,body[data-theme="dark"] .app-content .section-heading{color:#f5f5f5!important}
        /* Material-style floating fixed navbar */
        body.navbar-fixed .app-header{position:sticky!important;top:18px!important;margin:18px 22px 0!important;width:calc(100% - 44px)!important;height:68px!important;border:1px solid var(--line)!important;border-radius:13px!important;background:var(--surface)!important;box-shadow:0 5px 18px rgba(0,0,0,.055)!important;backdrop-filter:blur(12px)}
        body:not(.navbar-fixed) .app-header{position:relative!important;top:auto!important;margin:0!important;width:100%!important;height:78px!important;border:0!important;border-radius:0!important;box-shadow:none!important}
        body[data-theme="dark"].navbar-fixed .app-header{background:#171717!important;border-color:#303030!important;box-shadow:0 5px 18px rgba(0,0,0,.3)!important}
        @media(max-width:991.98px){.app-sidebar{margin:6px!important;height:calc(100vh - 12px)!important}.app-content{padding:20px 16px 30px!important}body.navbar-fixed .app-header{top:10px!important;margin:10px 12px 0!important;width:calc(100% - 24px)!important}}
        @media(max-width:575.98px){.app-content{padding:16px 12px 24px!important}.app-sidebar{border-radius:0!important;margin:0!important;height:100vh!important}body.navbar-fixed .app-header{top:8px!important;margin:8px!important;width:calc(100% - 16px)!important;height:58px!important;padding:0 12px!important}}

    
        /* Final layout corrections: pinned full-height sidenav and complete status footer */
        .app-sidebar{
            position:fixed!important;left:8px!important;top:8px!important;bottom:8px!important;
            width:250px!important;height:auto!important;min-height:0!important;margin:0!important;
            display:flex!important;flex-direction:column!important;overflow:hidden!important;
            border-radius:14px!important;z-index:1035!important;
        }
        .sidebar-brand{flex:0 0 78px!important;min-height:78px!important}
        .sidebar-wrapper{
            display:flex!important;flex:1 1 auto!important;flex-direction:column!important;
            min-height:0!important;height:auto!important;overflow-y:auto!important;overflow-x:hidden!important;
            padding:14px 12px 12px!important;scrollbar-width:thin;
        }
        .sidebar-wrapper nav{flex:0 0 auto!important}
        .sidebar-status{
            display:block!important;flex:0 0 auto!important;width:100%!important;
            margin:18px 0 0!important;padding:14px!important;box-sizing:border-box!important;
            border-radius:12px!important;min-height:66px!important;
        }
        .sidebar-status .status-caption{font-size:9px;letter-spacing:1.15px;font-weight:800;line-height:1.4}
        .sidebar-status .status-line{display:flex;align-items:center;gap:8px;margin-top:9px;font-size:11px;white-space:normal;line-height:1.4}
        .sidebar-status .status-dot{width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:#48c6a0;box-shadow:0 0 0 4px rgba(72,198,160,.12)}
        /* Reserve space for fixed sidenav while keeping the main workspace fluid */
        .app-header,.app-main,.app-footer{margin-left:266px!important;width:calc(100% - 266px)!important}
        body.navbar-fixed .app-header{margin-left:284px!important;width:calc(100% - 306px)!important}
        body:not(.navbar-fixed) .app-header{margin-left:266px!important;width:calc(100% - 266px)!important}
        /* White sidenav means a white fixed navbar too, even in dark workspace mode */
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header{
            background:#fff!important;color:#171717!important;border:1px solid #e7e7e7!important;
            box-shadow:0 5px 18px rgba(0,0,0,.08)!important;
        }
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .topbar-kicker,
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .topbar-title,
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .topbar-user,
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .topbar-user div,
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .btn-link{color:#171717!important}
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .appearance-trigger,
        body[data-theme="dark"][data-sidebar-type="white"].navbar-fixed .app-header .btn-logout{background:#fff!important;color:#252629!important;border-color:#dedede!important}
        @media(max-width:991.98px){
            .app-sidebar{left:6px!important;top:6px!important;bottom:6px!important;width:240px!important}
            .app-header,.app-main,.app-footer{margin-left:0!important;width:100%!important}
            body.navbar-fixed .app-header{margin-left:12px!important;width:calc(100% - 24px)!important}
        }
        @media(max-width:767.98px){
            .app-sidebar{width:250px!important;transform:translateX(-110%);transition:transform .25s ease}
            body.sidebar-open .app-sidebar{transform:translateX(0)}
            .app-header,.app-main,.app-footer{margin-left:0!important;width:100%!important}
            body.navbar-fixed .app-header{margin-left:8px!important;width:calc(100% - 16px)!important}
        }

    
        /* Ensure selected accent swatch is applied in every sidenav mode, including White */
        body .app-sidebar .sidebar-menu .nav-link.active{
            background:var(--sidebar-color,#252629)!important;
            border-color:var(--sidebar-color,#252629)!important;
            color:#fff!important;
            box-shadow:0 5px 14px color-mix(in srgb,var(--sidebar-color,#252629) 25%,transparent)!important;
        }
        body .app-sidebar .sidebar-menu .nav-link.active *,
        body .app-sidebar .sidebar-menu .nav-link.active .nav-icon{color:#fff!important}
        body[data-sidebar-type="white"] .app-sidebar .sidebar-menu .nav-link.active{
            background:var(--sidebar-color,#252629)!important;
        }
        body[data-sidebar-type="transparent"] .app-sidebar .sidebar-menu .nav-link.active{
            background:var(--sidebar-color,#252629)!important;
        }
        body[data-sidebar-type="dark"] .app-sidebar .sidebar-menu .nav-link.active{
            background:var(--sidebar-color,#252629)!important;
        }

    
        /* Fixed navbar remains a clean white Material surface in dark and transparent sidenav modes */
        body.navbar-fixed[data-sidebar-type="dark"] .app-header,
        body.navbar-fixed[data-sidebar-type="transparent"] .app-header{
            background:#fff!important;color:#171717!important;border:1px solid #e7e7e7!important;
            box-shadow:0 8px 26px rgba(0,0,0,.09)!important;backdrop-filter:blur(14px)!important;
        }
        body.navbar-fixed[data-sidebar-type="dark"] .app-header *,
        body.navbar-fixed[data-sidebar-type="transparent"] .app-header *{
            color:#242424!important;
        }
        body.navbar-fixed[data-sidebar-type="dark"] .app-header .btn-logout,
        body.navbar-fixed[data-sidebar-type="dark"] .app-header .appearance-trigger,
        body.navbar-fixed[data-sidebar-type="transparent"] .app-header .btn-logout,
        body.navbar-fixed[data-sidebar-type="transparent"] .app-header .appearance-trigger{
            background:#fff!important;color:#242424!important;border-color:#dedede!important;
        }

    </style>
    @stack('css')
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg">
<div class="app-wrapper">
    <aside class="app-sidebar" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('pusat.dashboard') }}" class="brand-link">
                <span class="brand-mark"><i class="fas fa-landmark"></i></span>
                <span class="brand-copy"><strong>SMB ADMIN PUSAT</strong><small>GOVERNANCE PORTAL</small></span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav>
                <div class="sidebar-section">WORKSPACE</div>
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item"><a href="{{ route('pusat.dashboard') }}" class="nav-link {{ request()->routeIs('pusat.dashboard') ? 'active' : '' }}"><i class="nav-icon fas fa-th-large"></i><p>Ringkasan utama</p></a></li>
                </ul>
                <div class="sidebar-section">MANAJEMEN CABANG</div>
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item"><a href="{{ route('pusat.cabang.index') }}" class="nav-link {{ request()->routeIs('pusat.cabang.*') && !request()->routeIs('pusat.cabang.create') ? 'active' : '' }}"><i class="nav-icon fas fa-building"></i><p>Data cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.cabang.create') }}" class="nav-link {{ request()->routeIs('pusat.cabang.create') ? 'active' : '' }}"><i class="nav-icon fas fa-plus-circle"></i><p>Tambah cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.pengguna.index') }}" class="nav-link {{ request()->routeIs('pusat.pengguna.index') ? 'active' : '' }}"><i class="nav-icon fas fa-users"></i><p>Pengguna cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.pengguna.create') }}" class="nav-link {{ request()->routeIs('pusat.pengguna.create') ? 'active' : '' }}"><i class="nav-icon fas fa-user-plus"></i><p>Tambah pengguna</p></a></li>
                </ul>
                <div class="sidebar-section">PELAPORAN & PENGAWASAN</div>
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item"><a href="{{ route('pusat.pengajuan.index') }}" class="nav-link {{ request()->routeIs('pusat.pengajuan.*') ? 'active' : '' }}"><i class="nav-icon fas fa-clipboard-check"></i><p>Pengajuan cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.periode.index') }}" class="nav-link {{ request()->routeIs('pusat.periode.*') ? 'active' : '' }}"><i class="nav-icon fas fa-calendar-alt"></i><p>Periode laporan</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.laporan.index') }}" class="nav-link {{ request()->routeIs('pusat.laporan.*') ? 'active' : '' }}"><i class="nav-icon fas fa-chart-line"></i><p>Laporan pemerintah</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.audit.index') }}" class="nav-link {{ request()->routeIs('pusat.audit.*') ? 'active' : '' }}"><i class="nav-icon fas fa-shield-alt"></i><p>Audit sistem</p></a></li>
                </ul>
            </nav>
            <div class="sidebar-status" style="border:1px solid rgba(127,127,127,.22);background:rgba(127,127,127,.07)">
                <div class="status-caption" style="color:var(--muted)">SYSTEM STATUS</div>
                <div class="status-line" style="color:var(--ink)"><span class="status-dot"></span>Portal pusat aktif</div>
            </div>
        </div>
    </aside>
    <nav class="app-header navbar navbar-expand">
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-secondary p-0 me-3" type="button" data-lte-toggle="sidebar" aria-label="Buka menu"><i class="fas fa-bars"></i></button>
            <div><div class="topbar-kicker">SMB Integrated Management</div><div class="topbar-title">@yield('judul', 'Admin Pusat')</div></div>
        </div>
        <div class="ms-auto d-flex align-items-center" style="gap:18px">
            <button type="button" class="appearance-trigger" id="openAppearance" aria-label="Pengaturan tampilan" title="Pengaturan tampilan"><i class="fas fa-sliders-h"></i></button>
            <div class="topbar-user">
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <div class="d-none d-sm-block"><div style="font-size:11px;font-weight:800;color:#263a32">{{ auth()->user()->name ?? 'Administrator' }}</div><div style="font-size:10px;color:#8a9992">Administrator Pusat</div></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-logout" type="submit"><i class="fas fa-sign-out-alt me-1"></i><span class="d-none d-sm-inline">Keluar</span></button></form>
        </div>
    </nav>
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid">
                @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @if($errors->any())<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
                @yield('konten')
            </div>
        </div>
    </main>
    <footer class="app-footer"><strong>SMB Integrated Management System</strong><span class="float-end d-none d-sm-inline">Government Control Center · © {{ date('Y') }}</span></footer>
</div>
<div class="appearance-backdrop" id="appearanceBackdrop"></div>
<aside class="appearance-panel" id="appearancePanel" aria-label="Pengaturan tampilan" aria-hidden="true">
    <div class="appearance-head"><div><h3>Pengaturan tampilan</h3><p>Atur suasana kerja portal Admin Pusat.</p></div><button class="appearance-close" id="closeAppearance" aria-label="Tutup"><i class="fas fa-times"></i></button></div>
    <div class="setting-label">Warna sidebar</div>
    <div class="accent-options sidebar-colors">
        <button class="accent-swatch" style="background:#e91e63" data-sidebar-color="#e91e63" aria-label="Pink"></button>
        <button class="accent-swatch" style="background:#252629" data-sidebar-color="#252629" aria-label="Charcoal"></button>
        <button class="accent-swatch" style="background:#03a9f4" data-sidebar-color="#03a9f4" aria-label="Blue"></button>
        <button class="accent-swatch" style="background:#4caf50" data-sidebar-color="#4caf50" aria-label="Green"></button>
        <button class="accent-swatch" style="background:#ff9800" data-sidebar-color="#ff9800" aria-label="Orange"></button>
        <button class="accent-swatch" style="background:#f44336" data-sidebar-color="#f44336" aria-label="Red"></button>
    </div>
    <div class="setting-label">Tipe sidebar</div><div class="setting-help">Pilih karakter navigasi Admin Pusat.</div>
    <div class="sidenav-options">
        <button class="sidenav-option" data-sidenav="dark">Gelap</button>
        <button class="sidenav-option" data-sidenav="transparent">Transparan</button>
        <button class="sidenav-option" data-sidenav="white">Putih</button>
    </div>
    <div class="setting-row"><div>Navbar fixed<small>Menjaga header tetap terlihat saat scroll.</small></div><input class="setting-switch" type="checkbox" id="navbarFixedSetting" checked></div>
    <div class="setting-row"><div>Light / Dark<small>Ganti tema seluruh area kerja.</small></div><input class="setting-switch" type="checkbox" id="darkModeSetting"></div>
    <button type="button" id="resetAppearance" class="btn btn-block mt-4" style="border:1px solid var(--line);border-radius:10px;color:var(--ink);font-size:11px;font-weight:700;padding:10px"><i class="fas fa-undo me-2"></i> Kembalikan pengaturan awal</button>
</aside>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="{{ asset('Admin_Dashboard/dist/js/adminlte.js') }}"></script>
<script>
(function(){
    const body=document.body,panel=document.getElementById('appearancePanel'),backdrop=document.getElementById('appearanceBackdrop');
    const colorButtons=[...document.querySelectorAll('[data-sidebar-color]')],typeButtons=[...document.querySelectorAll('[data-sidenav]')];
    const darkToggle=document.getElementById('darkModeSetting'),fixedToggle=document.getElementById('navbarFixedSetting');
    const saved=(key,fallback)=>{try{return localStorage.getItem(key)||fallback}catch(e){return fallback}};
    function setTheme(dark){body.dataset.theme=dark?'dark':'light';darkToggle.checked=dark;localStorage.setItem('smb-pusat-theme-mode-v3',dark?'dark':'light')}
    function setSidebarColor(color){body.style.setProperty('--sidebar-color',color);localStorage.setItem('smb-pusat-sidebar-color-v3',color);colorButtons.forEach(b=>b.classList.toggle('active',b.dataset.sidebarColor===color))}
    function setSidebarType(type){body.dataset.sidebarType=type;localStorage.setItem('smb-pusat-sidebar-type-v3',type);typeButtons.forEach(b=>b.classList.toggle('active',b.dataset.sidenav===type))}
    function setFixed(value){body.classList.toggle('navbar-fixed',value);fixedToggle.checked=value;localStorage.setItem('smb-pusat-navbar-fixed-v3',value?'on':'off')}
    function open(){panel.classList.add('open');backdrop.classList.add('open');panel.setAttribute('aria-hidden','false')}
    function close(){panel.classList.remove('open');backdrop.classList.remove('open');panel.setAttribute('aria-hidden','true')}
    document.getElementById('openAppearance').addEventListener('click',open);document.getElementById('closeAppearance').addEventListener('click',close);backdrop.addEventListener('click',close);
    colorButtons.forEach(b=>b.addEventListener('click',()=>setSidebarColor(b.dataset.sidebarColor)));
    typeButtons.forEach(b=>b.addEventListener('click',()=>setSidebarType(b.dataset.sidenav)));
    darkToggle.addEventListener('change',()=>setTheme(darkToggle.checked));
    fixedToggle.addEventListener('change',()=>setFixed(fixedToggle.checked));
    document.getElementById('resetAppearance').addEventListener('click',()=>{setTheme(false);setSidebarColor('#252629');setSidebarType('white');setFixed(true)});
    setTheme(saved('smb-pusat-theme-mode-v3','light')==='dark');
    setSidebarColor(saved('smb-pusat-sidebar-color-v3','#252629'));
    setSidebarType(saved('smb-pusat-sidebar-type-v3','white'));
    setFixed(saved('smb-pusat-navbar-fixed-v3','on')==='on');
    document.addEventListener('keydown',e=>{if(e.key==='Escape')close()});
})();
</script>
@stack('scripts')
</body>
</html>
