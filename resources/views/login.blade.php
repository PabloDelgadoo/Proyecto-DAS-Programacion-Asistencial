<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAS - Iniciar Sesión</title>
    
    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Fuente Inter para estilo moderno de dashboard -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #0c1424;
            --card-bg: #131f37;
            --input-bg: #1c2b4a;
            --input-border: #2c3f66;
            --teal-accent: #00bfa5;
            --teal-hover: #00a58e;
            --teal-glow: rgba(0, 191, 165, 0.25);
            --text-title: #ffffff;
            --text-muted: #8e9eb5;
            --text-label: #cad5e2;
        }

        body {
            background-color: var(--bg-main);
            background-image: 
                radial-gradient(at 0% 0%, rgba(0, 191, 165, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(30, 58, 138, 0.15) 0px, transparent 50%);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-title);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px 12px;
        }

        .login-card {
            background-color: var(--card-bg);
            border: 1px solid var(--input-border);
            border-radius: 18px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            width: 100%;
            max-width: 440px;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        /* Isotipo Cruz DAS bicolor */
        .das-cross {
            position: relative;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .das-cross .bar {
            position: absolute;
            border-radius: 4px;
        }

        .das-cross .bar-v {
            width: 10px;
            height: 30px;
            background: #ffffff;
        }

        .das-cross .bar-h-left {
            width: 11px;
            height: 10px;
            left: 1px;
            background: #ffffff;
            border-top-left-radius: 4px;
            border-bottom-left-radius: 4px;
        }

        .das-cross .bar-h-right {
            width: 11px;
            height: 10px;
            right: 1px;
            background: var(--teal-accent);
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
        }

        .brand-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            margin: 0;
            line-height: 1;
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-label);
            margin-bottom: 6px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            z-index: 5;
            transition: color 0.2s;
        }

        .form-control-custom {
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            color: #ffffff;
            border-radius: 10px;
            padding: 12px 14px 12px 42px;
            font-size: 14px;
            width: 100%;
            transition: all 0.2s ease;
        }

        .form-control-custom::placeholder {
            color: #556987;
        }

        .form-control-custom:focus {
            background-color: var(--input-bg);
            border-color: var(--teal-accent);
            color: #ffffff;
            box-shadow: 0 0 0 4px var(--teal-glow);
            outline: none;
        }

        .input-group-custom:focus-within .input-icon {
            color: var(--teal-accent);
        }

        .btn-das {
            background-color: var(--teal-accent);
            color: #0c1424;
            font-weight: 700;
            font-size: 15px;
            padding: 12px;
            border-radius: 10px;
            border: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 191, 165, 0.3);
        }

        .btn-das:hover {
            background-color: var(--teal-hover);
            color: #0c1424;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(0, 191, 165, 0.45);
        }

        .btn-das:active {
            transform: translateY(0);
        }

        /* Alertas tematizadas */
        .alert-dark-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-dark-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
            border-radius: 10px;
            font-size: 13px;
        }

        .card-footer-info {
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            text-align: center;
            padding: 14px;
            color: #556987;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="p-4 p-sm-5 pb-4">
        <!-- Logo y cabecera con el isotipo de la imagen -->
        <div class="text-center mb-4">
            <div class="brand-logo-container">
                <div class="das-cross">
                    <div class="bar bar-v"></div>
                    <div class="bar bar-h-left"></div>
                    <div class="bar bar-h-right"></div>
                </div>
                <div class="text-start">
                    <h1 class="brand-title">DAS</h1>
                    <div class="brand-subtitle">DROGUERÍA</div>
                </div>
            </div>
            <p class="text-muted small mb-0">Sistema de Gestión y Control Asistencial</p>
        </div>

        <!-- Mensajes del Sistema -->
        @if(session('error'))
            <div class="alert alert-dark-danger d-flex align-items-center mb-3" id="mensajeError" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 flex-shrink-0"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-dark-success d-flex align-items-center mb-3" id="mensajeExito" role="alert">
                <i class="bi bi-check-circle-fill me-2 flex-shrink-0"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-dark-danger d-flex align-items-center mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2 flex-shrink-0"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <!-- Formulario -->
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <div class="input-group-custom">
                    <i class="bi bi-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control-custom"
                        placeholder="ejemplo@das.cl"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Contraseña (RUT)</label>
                <div class="input-group-custom">
                    <i class="bi bi-shield-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control-custom"
                        placeholder="12.345.678-9"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-das w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
            </button>
        </form>
    </div>

    <div class="card-footer-info">
        Dirección de Administración de Salud &copy; {{ date('Y') }}
    </div>
</div>

<script>
    setTimeout(function () {
        document.querySelectorAll('#mensajeError, #mensajeExito').forEach(function (mensaje) {
            mensaje.style.transition = 'opacity 0.5s ease';
            mensaje.style.opacity = '0';
            setTimeout(function () {
                mensaje.remove();
            }, 500);
        });
    }, 3500);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>