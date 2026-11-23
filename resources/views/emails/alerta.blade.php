<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $tituloAlerta }}</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="padding:18px 24px;background:#0f172a;color:#ffffff;">
                <div style="font-size:18px;font-weight:bold;letter-spacing:-.01em;">DAS · Programación Asistencial</div>
                <div style="font-size:10px;font-weight:bold;letter-spacing:.18em;text-transform:uppercase;color:#2dd4bf;margin-top:2px;">Alerta automática</div>
            </td>
        </tr>

        <tr>
            <td style="padding:24px;">
                <h1 style="margin:0 0 6px;font-size:19px;color:#0f172a;">{{ $tituloAlerta }}</h1>

                @if($regla)
                    <p style="margin:0 0 14px;font-size:12.5px;color:#64748b;">
                        Regla: <strong style="color:#334155;">{{ $regla }}</strong>
                        @if($periodo)
                            · Período: <strong style="color:#334155;">{{ $periodo }}</strong>
                        @endif
                    </p>
                @endif

                <p style="margin:0;font-size:14px;line-height:1.55;color:#334155;">{{ $mensajeAlerta }}</p>

                @if($url)
                    <p style="margin:22px 0 0;">
                        <a href="{{ $url }}"
                           style="display:inline-block;padding:10px 18px;background:#0d9488;color:#ffffff;text-decoration:none;border-radius:8px;font-size:13.5px;font-weight:bold;">
                            Revisar en el sistema
                        </a>
                    </p>
                @endif

                <p style="margin:20px 0 0;font-size:11.5px;color:#94a3b8;">
                    Este aviso lo genera automáticamente el sistema DAS según las reglas configuradas en Alertas.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
