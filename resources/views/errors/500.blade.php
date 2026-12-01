<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS · Error del servidor</title>
    <style>
        :root {
            color-scheme: light dark;
            --fondo: #f1f5f9;
            --tarjeta: #ffffff;
            --borde: #e2e8f0;
            --texto: #334155;
            --titulo: #0f172a;
            --suave: #64748b;
            --marca: #0f2a5c;
            --acento: #0d9488;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --fondo: #0b1220;
                --tarjeta: #111c2e;
                --borde: #24344d;
                --texto: #c7d2e1;
                --titulo: #f1f5f9;
                --suave: #8fa2bb;
                --marca: #e2e8f0;
                --acento: #2dd4bf;
            }
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--fondo);
            color: var(--texto);
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        .tarjeta {
            width: 100%;
            max-width: 440px;
            padding: 36px 32px 32px;
            background: var(--tarjeta);
            border: 1px solid var(--borde);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .12);
            text-align: center;
        }

        .icono {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: rgba(13, 148, 136, .12);
            color: var(--acento);
            margin-bottom: 20px;
        }

        .marca {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--marca);
        }

        .marca span {
            display: block;
            margin-top: 2px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--acento);
        }

        h1 {
            margin: 0 0 10px;
            font-size: 22px;
            font-weight: 700;
            color: var(--titulo);
        }

        p {
            margin: 0 0 24px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--suave);
        }

        .boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            border-radius: 10px;
            background: #0f2a5c;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .boton:active { transform: translateY(1px); }

        .codigo {
            margin-top: 22px;
            font-size: 11px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--suave);
        }
    </style>
</head>
<body>
    <main class="tarjeta">
        <span class="icono" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 9v4"/>
                <path d="M12 17h.01"/>
                <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            </svg>
        </span>

        <p class="marca">DAS <span>Programación</span></p>

        <h1>Error del servidor</h1>

        <p>Ocurrió un problema inesperado al procesar tu solicitud. Vuelve a intentarlo en unos minutos; si el problema persiste, avisa al administrador del sistema.</p>

        <a class="boton" href="{{ url('/') }}">Volver al inicio</a>

        <p class="codigo">Error 500</p>
    </main>
</body>
</html>
