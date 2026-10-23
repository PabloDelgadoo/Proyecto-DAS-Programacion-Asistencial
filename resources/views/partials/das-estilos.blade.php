{{-- Estilos del menú lateral y la barra superior (mismos colores del sidebar del Dashboard) --}}
<style>
    body{margin:0;background:#f4f8fc;color:#263746;font-family:Arial,sans-serif}

    /* Barra superior */
    .ds-topbar{height:64px;margin-left:220px;padding:0 25px;background:#fff;border-bottom:1px solid #e3e9ef;display:flex;justify-content:space-between;align-items:center}
    .ds-topbar-titulo{font-weight:600;color:#465b6b}
    .ds-user{display:flex;align-items:center;gap:10px;color:#263746;font-size:14px}
    .ds-user-photo{width:36px;height:36px;border-radius:50%;object-fit:cover}
    .ds-btn-salir{border:1px solid #d5dee6;background:#fff;color:#465b6b;font-size:13px}
    .ds-btn-salir:hover{background:#f1f5f9;color:#0f172a}

    /* Menú lateral */
    .ds-sidebar{position:fixed;top:0;left:0;bottom:0;z-index:1030;width:220px;box-sizing:border-box;padding:20px 12px;background:#0f172a;border-right:1px solid #1e293b;display:flex;flex-direction:column}
    .ds-sidebar-top{flex-grow:1;overflow-y:auto}
    .ds-sidebar-bottom{margin-top:auto;padding-top:14px;border-top:1px solid #1e293b}
    .ds-sidebar-marca{display:flex;align-items:center;gap:10px;padding:0 8px 22px;color:#fff;text-decoration:none;font-size:20px;font-weight:700;line-height:1.1}
    .ds-sidebar-marca span{display:block;font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:#38bdf8}
    .ds-sidebar-marca:hover{color:#fff}
    .ds-sidebar-titulo{margin:0 0 8px;padding:0 12px;font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:#64748b}
    .ds-sidebar a.ds-link{display:flex;align-items:center;gap:10px;height:40px;padding:0 12px;margin-bottom:4px;border-radius:6px;border-left:3px solid transparent;color:#94a3b8;text-decoration:none;font-size:13.5px;transition:all .2s ease}
    .ds-sidebar a.ds-link i{width:18px;font-size:16px;text-align:center}
    .ds-sidebar a.ds-link:hover{background:#1e293b;color:#f1f5f9}
    .ds-sidebar a.ds-link.active{background:#1e293b;color:#00bfa5;border-left-color:#00bfa5;border-top-left-radius:0;border-bottom-left-radius:0;font-weight:600}

    /* Contador en el menú lateral */
    .ds-link-contador{margin-left:auto;min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:#e5484d;color:#fff;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center}

    /* Campana de notificaciones */
    .ds-campana{position:relative;width:38px;height:38px;border-radius:50%;border:1px solid #d5dee6;background:#fff;color:#465b6b;display:inline-flex;align-items:center;justify-content:center;font-size:17px;margin-right:4px}
    .ds-campana:hover,.ds-campana[aria-expanded="true"]{background:#f1f5f9;color:#0f172a}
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
    .ds-layout{min-height:calc(100vh - 64px);padding-left:220px;display:flex}
    .ds-main{flex:1;min-width:0}
    .ds-layout > .ds-main{margin-left:0;width:auto}

    @media(max-width:850px){
        .ds-topbar{margin-left:0}
        .ds-sidebar{position:static;width:100%;padding:12px}
        .ds-sidebar-marca{padding-bottom:12px}
        .ds-sidebar-bottom{padding-top:6px}
        .ds-layout{padding-left:0;flex-direction:column}
    }
</style>
