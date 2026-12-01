{{-- Estilos del menú lateral y la barra superior (mismos colores del sidebar del Dashboard) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/dark-mode.css') }}" rel="stylesheet">
<script>
    (function () {
        var raiz = document.documentElement;
        if (localStorage.getItem('das-theme') === 'dark') {
            raiz.classList.add('dark');
            raiz.setAttribute('data-bs-theme', 'dark');
        }
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-theme-toggle]').forEach(function (boton) {
                boton.addEventListener('click', function () {
                    var oscuro = raiz.classList.toggle('dark');
                    raiz.setAttribute('data-bs-theme', oscuro ? 'dark' : 'light');
                    localStorage.setItem('das-theme', oscuro ? 'dark' : 'light');
                });
            });
        });
    })();
</script>
<style>
    body{margin:0;background:#f4f8fc;color:#263746;font-family:Arial,sans-serif}

    /* Barra superior */
    .ds-topbar{height:64px;margin-left:0;padding:0 25px;background:#fff;border-bottom:1px solid #e3e9ef;display:flex;justify-content:space-between;align-items:center}
    .ds-topbar-izq{display:flex;align-items:center;gap:12px;min-width:0}
    .ds-menu-btn{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#475569;font-size:18px}
    .ds-menu-btn:hover{background:#f8fafc}
    .ds-topbar-titulo{font-weight:600;color:#465b6b}
    .ds-user{display:flex;align-items:center;gap:10px;color:#263746;font-size:14px}
    .ds-user-photo{width:36px;height:36px;border-radius:50%;object-fit:cover}
    .ds-btn-salir{border:1px solid #d5dee6;background:#fff;color:#465b6b;font-size:13px}
    .ds-btn-salir:hover{background:#f1f5f9;color:#0f172a}

    /* Menú lateral: mismas medidas, colores y tipografía que layouts/app */
    .ds-sidebar{position:fixed;top:0;left:0;bottom:0;z-index:1030;width:256px;box-sizing:border-box;padding:20px 12px;background:#0f172a;border-right:1px solid #1e293b;display:flex;flex-direction:column;overflow-y:auto;font-family:"IBM Plex Sans",Arial,sans-serif;transform:translateX(-100%);transition:transform .2s ease}
    .ds-sidebar.is-open{transform:none}
    .ds-sidebar-overlay{position:fixed;inset:0;z-index:1029;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);display:none}
    .ds-sidebar-overlay.is-open{display:block}
    .ds-sidebar::-webkit-scrollbar{width:6px}
    .ds-sidebar::-webkit-scrollbar-thumb{background:rgba(148,163,184,.35);border-radius:999px}
    .ds-sidebar-nav{flex:1;display:flex;flex-direction:column;gap:24px}
    .ds-sidebar-bottom{margin-top:auto;border-top:1px solid #1e293b;padding-top:12px}
    .ds-sidebar-marca{display:flex;align-items:center;gap:12px;padding:0 12px 24px;color:#fff;text-decoration:none}
    .ds-sidebar-marca:hover{color:#fff}
    .ds-marca-icono{display:flex;align-items:center;justify-content:center;width:40px;height:40px;flex-shrink:0;border-radius:12px;background:rgba(20,184,166,.1);color:#2dd4bf;box-shadow:inset 0 0 0 1px rgba(20,184,166,.3)}
    .ds-marca-texto{line-height:1.1}
    .ds-marca-titulo{display:block;font-size:20px;font-weight:700;letter-spacing:-.025em}
    .ds-marca-subtitulo{display:block;font-size:10px;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:#2dd4bf}
    .ds-sidebar-seccion{display:flex;align-items:center;gap:8px;margin:0 0 8px;padding:0 12px;font-size:10.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#64748b}
    .ds-sidebar-seccion span{border-radius:4px;background:#1e293b;padding:2px 6px;font-size:9.5px;color:#2dd4bf}
    .ds-sidebar-grupo{display:flex;flex-direction:column;gap:4px}
    .ds-sidebar a.ds-link{display:flex;align-items:center;gap:12px;height:40px;padding:0 12px;border-radius:8px;color:#94a3b8;text-decoration:none;font-size:13.5px;transition:background-color .15s ease,color .15s ease}
    .ds-sidebar a.ds-link i{width:16px;text-align:center}
    .ds-sidebar a.ds-link:hover{background:#1e293b;color:#f1f5f9}
    .ds-sidebar a.ds-link.active{background:#1e293b;color:#2dd4bf;font-weight:600}

    /* Contador en el menú lateral */
    .ds-link-contador{margin-left:auto;min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:#f43f5e;color:#fff;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center}

    /* Campana de notificaciones */
    .ds-campana{position:relative;width:38px;height:38px;border-radius:50%;border:1px solid #d5dee6;background:#fff;color:#465b6b;display:inline-flex;align-items:center;justify-content:center;font-size:17px;margin-right:4px}
    .ds-campana:hover,.ds-campana[aria-expanded="true"]{background:#f1f5f9;color:#0f172a}
    .ds-tema .icono-sol{display:none}
    html.dark .ds-tema .icono-sol{display:block}
    html.dark .ds-tema .icono-luna{display:none}
    .ds-campana-contador{position:absolute;top:-4px;right:-4px;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:#e5484d;color:#fff;font-size:10.5px;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid #fff}
    .ds-notif-menu{width:360px;max-width:92vw;border:1px solid #e3e9ef;border-radius:12px;box-shadow:0 10px 30px rgba(15,23,42,.12);overflow:hidden}
    .ds-notif-cabecera{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #eef3f7;font-size:14px}
    .ds-notif-nuevas{font-size:12px;font-weight:600;color:#00a08a;background:#e0f7f3;border-radius:999px;padding:2px 9px}
    .ds-notif-item{width:100%;display:flex;gap:12px;align-items:flex-start;text-align:left;padding:12px 16px;border:none;border-bottom:1px solid #f1f5f9;background:#fff}
    .ds-notif-item:hover{background:#f8fafc}
    .ds-notif-item.no-leida{background:#f0fbf9}
    .ds-notif-item.no-leida .ds-notif-titulo::after{content:"";display:inline-block;width:7px;height:7px;margin-left:6px;border-radius:50%;background:#00bfa5;vertical-align:middle}
    .ds-notif-icono{width:34px;height:34px;flex-shrink:0;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px}
    .ds-notif-texto{display:flex;flex-direction:column;gap:2px;min-width:0}
    .ds-notif-titulo{font-size:13.5px;font-weight:700;color:#263746}
    .ds-notif-mensaje{font-size:12.5px;color:#526675;line-height:1.35}
    .ds-notif-tiempo{font-size:11.5px;color:#94a3b8}
    .ds-notif-vacio{padding:28px 16px;text-align:center;color:#718394;font-size:13px}
    .ds-notif-vacio i{display:block;font-size:26px;color:#cbd5e1;margin-bottom:6px}
    .ds-notif-pie{display:flex;justify-content:space-between;align-items:center;padding:10px 16px;background:#f8fafc}
    .ds-notif-accion{border:none;background:none;padding:0;font-size:12.5px;font-weight:600;color:#087eb5;text-decoration:none}
    .ds-notif-accion:hover{text-decoration:underline;color:#075f88}
    .notif-verde{background:#e4f5eb;color:#187545}
    .notif-amarillo{background:#fff4dc;color:#946200}
    .notif-rojo{background:#fdecec;color:#b42318}
    .notif-azul{background:#e6f5fc;color:#087eb5}

    /* Contenido */
    .ds-layout{min-height:calc(100vh - 64px);padding-left:0;display:flex}
    .ds-main{flex:1;min-width:0}
    .ds-layout > .ds-main{margin-left:0;width:auto}

    @media(min-width:1024px){
        .ds-sidebar{transform:none}
        .ds-sidebar-overlay{display:none !important}
        .ds-menu-btn{display:none}
        .ds-topbar{margin-left:256px}
        .ds-layout{padding-left:256px}
    }
</style>
