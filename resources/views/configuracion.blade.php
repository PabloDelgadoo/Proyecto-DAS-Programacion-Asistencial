<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - DAS</title>
    @include('partials.das-estilos')
    <style>
        .content-das{padding:28px}
        .page-title{margin-bottom:5px;font-size:27px;font-weight:700}
        .page-subtitle{color:#718394;margin-bottom:0}
        .panel-das{background:#fff;border:1px solid #e3e9ef;border-radius:12px}
        .semaforo-luz{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:6px;vertical-align:middle}
        .luz-roja{background:#dc3545}
        .luz-amarilla{background:#ffc107}
        .luz-verde{background:#198754}
        .nota-ayuda{font-size:13px;color:#718394}
        @media(max-width:850px){ .content-das{padding:18px} }
    </style>
</head>
<body>

@include('partials.das-navbar')

<div class="ds-layout">
    @include('partials.das-sidebar')

    <main class="ds-main content-das">
        <div class="mb-4">
            <h1 class="page-title">Configuración</h1>
            <p class="page-subtitle">
                Parámetros de evaluación del cumplimiento. Los cambios aplican al dashboard y a los reportes.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @php
            $umbralAmarillo = old('semaforo_umbral_amarillo', $valores['semaforo_umbral_amarillo'] ?? 50);
            $umbralVerde = old('semaforo_umbral_verde', $valores['semaforo_umbral_verde'] ?? 80);
        @endphp

        <section class="panel-das p-4 mb-4">
            <h5 class="fw-bold mb-3">Umbrales del semáforo</h5>

            <form method="POST" action="{{ route('configuracion.update') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="semaforo_umbral_amarillo" class="form-label">Umbral amarillo (%)</label>
                        <input type="number"
                               class="form-control"
                               id="semaforo_umbral_amarillo"
                               name="semaforo_umbral_amarillo"
                               min="1"
                               max="99"
                               value="{{ $umbralAmarillo }}"
                               required>
                        <div class="form-text">
                            Bajo este porcentaje el cumplimiento se marca en rojo. Desde aquí y hasta el umbral verde, queda en amarillo.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="semaforo_umbral_verde" class="form-label">Umbral verde (%)</label>
                        <input type="number"
                               class="form-control"
                               id="semaforo_umbral_verde"
                               name="semaforo_umbral_verde"
                               min="2"
                               max="100"
                               value="{{ $umbralVerde }}"
                               required>
                        <div class="form-text">
                            Desde este porcentaje el cumplimiento se considera adecuado.
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border mt-4 mb-4">
                    <div class="mb-1"><span class="semaforo-luz luz-roja"></span>Rojo: menos de {{ $umbralAmarillo }}%</div>
                    <div class="mb-1"><span class="semaforo-luz luz-amarilla"></span>Amarillo: entre {{ $umbralAmarillo }}% y {{ max($umbralAmarillo, $umbralVerde - 1) }}%</div>
                    <div><span class="semaforo-luz luz-verde"></span>Verde: {{ $umbralVerde }}% o más</div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Guardar cambios
                </button>
            </form>
        </section>

        <p class="nota-ayuda mb-0">
            <i class="bi bi-info-circle me-1"></i>
            El umbral verde debe ser mayor que el amarillo. Cada cambio queda registrado en la bitácora.
        </p>
    </main>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
