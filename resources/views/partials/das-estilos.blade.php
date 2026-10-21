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

    /* Contenido */
    .ds-layout{min-height:calc(100vh - 64px);padding-left:220px;display:flex}
    .ds-main{flex:1;min-width:0}

    @media(max-width:850px){
        .ds-topbar{margin-left:0}
        .ds-sidebar{position:static;width:100%;padding:12px}
        .ds-sidebar-marca{padding-bottom:12px}
        .ds-sidebar-bottom{padding-top:6px}
        .ds-layout{padding-left:0;flex-direction:column}
    }
</style>
