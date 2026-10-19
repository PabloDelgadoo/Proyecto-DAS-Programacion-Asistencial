{{-- Estilos compartidos de la barra superior y el sidebar (paleta de "Asignación de Horas") --}}
<style>
    body{margin:0;background:#f4f8fc;color:#263746;font-family:Arial,sans-serif}
    .ds-topbar{background:#fff;min-height:64px;padding:12px 25px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e3edf4}
    .ds-brand{color:#168ac4;font-size:23px;font-weight:bold;text-decoration:none}
    .ds-brand:hover{color:#087eb5}
    .ds-user{display:flex;align-items:center;gap:10px;color:#263746}
    .ds-user-photo{width:38px;height:38px;border-radius:50%;object-fit:cover}
    .ds-btn-salir{background:#e8f5fc;color:#087eb5;border:none}
    .ds-btn-salir:hover{background:#d5edf9;color:#075f88}
    .ds-layout{display:flex;min-height:calc(100vh - 64px)}
    .ds-sidebar{width:230px;background:#fff;padding:25px 15px;flex-shrink:0;border-right:1px solid #e3edf4}
    .ds-sidebar a{display:block;padding:12px 15px;margin-bottom:6px;color:#465b6b;text-decoration:none;border-radius:7px;font-size:15px}
    .ds-sidebar a:hover,.ds-sidebar a.active{background:#e6f5fc;color:#087eb5}
    .ds-sidebar a.active{font-weight:600}
    .ds-main{flex:1;min-width:0}
    @media(max-width:850px){
        .ds-layout{flex-direction:column}
        .ds-sidebar{width:100%;padding:10px;border-right:none;border-bottom:1px solid #e3edf4}
        .ds-sidebar a{display:inline-block;margin:3px}
    }
</style>
