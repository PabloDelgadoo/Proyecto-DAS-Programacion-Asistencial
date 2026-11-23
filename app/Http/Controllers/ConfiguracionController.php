<?php

namespace App\Http\Controllers;

use App\Mail\AlertaMail;
use App\Models\Bitacora;
use App\Models\Configuracion;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConfiguracionController extends Controller
{
    private function soloAdministrador(): void
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para modificar la configuración.'
        );
    }

    public function index()
    {
        $this->soloAdministrador();

        $valores = Configuracion::pluck('valor', 'clave');

        $tipos = TipoActividad::withCount('actividades')
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->get();

        return view('configuracion', compact('valores', 'tipos'));
    }

    public function update(Request $request)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'semaforo_umbral_amarillo' => ['required', 'integer', 'min:1', 'max:99'],
            'semaforo_umbral_verde' => ['required', 'integer', 'min:2', 'max:100', 'gt:semaforo_umbral_amarillo'],
            'alertas_correo_activo' => ['nullable', 'boolean'],
            'alertas_correo_destinatarios' => ['nullable', 'string', 'max:500'],
        ], [
            'semaforo_umbral_amarillo.required' => 'Debes indicar el umbral amarillo.',
            'semaforo_umbral_amarillo.integer' => 'El umbral amarillo debe ser un número entero.',
            'semaforo_umbral_amarillo.min' => 'El umbral amarillo debe ser al menos 1%.',
            'semaforo_umbral_amarillo.max' => 'El umbral amarillo no puede superar 99%.',
            'semaforo_umbral_verde.required' => 'Debes indicar el umbral verde.',
            'semaforo_umbral_verde.integer' => 'El umbral verde debe ser un número entero.',
            'semaforo_umbral_verde.min' => 'El umbral verde debe ser al menos 2%.',
            'semaforo_umbral_verde.max' => 'El umbral verde no puede superar 100%.',
            'semaforo_umbral_verde.gt' => 'El umbral verde debe ser mayor que el umbral amarillo.',
        ]);

        $correos = collect(preg_split('/[,;\s]+/', (string) ($datos['alertas_correo_destinatarios'] ?? '')))
            ->map(fn ($correo) => trim((string) $correo))
            ->filter()
            ->unique()
            ->values();

        $invalidos = $correos->reject(fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL));

        if ($invalidos->isNotEmpty()) {
            throw ValidationException::withMessages([
                'alertas_correo_destinatarios' => 'Revisa estos correos: ' . $invalidos->implode(', ') . '.',
            ]);
        }

        $correoActivo = $request->boolean('alertas_correo_activo');

        Configuracion::actualizar('semaforo_umbral_amarillo', (string) $datos['semaforo_umbral_amarillo']);
        Configuracion::actualizar('semaforo_umbral_verde', (string) $datos['semaforo_umbral_verde']);
        Configuracion::actualizar('alertas_correo_activo', $correoActivo ? '1' : '0');
        Configuracion::actualizar('alertas_correo_destinatarios', $correos->implode(', '));

        Bitacora::registrar(
            'Configuración',
            'Parámetros',
            'Actualizó los umbrales del semáforo: amarillo ' . $datos['semaforo_umbral_amarillo']
                . '%, verde ' . $datos['semaforo_umbral_verde'] . '%. Alertas por correo: '
                . ($correoActivo ? 'activas' : 'desactivadas')
                . ($correos->isEmpty() ? ' (sin destinatarios fijos)' : ' (' . $correos->count() . ' destinatario(s))')
        );

        return redirect()->route('configuracion.index')
            ->with('success', 'Configuración actualizada correctamente.');
    }

    public function storeTipo(Request $request)
    {
        $this->soloAdministrador();

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('tipos_actividad', 'nombre')],
        ], [
            'nombre.required' => 'Debes indicar el nombre del tipo de actividad.',
            'nombre.max' => 'El nombre no puede superar los 80 caracteres.',
            'nombre.unique' => 'Ya existe un tipo de actividad con ese nombre.',
        ]);

        $tipo = TipoActividad::create([
            'codigo' => $this->codigoDisponible($datos['nombre']),
            'nombre' => $datos['nombre'],
            'activo' => true,
        ]);

        Bitacora::registrar(
            'Creación',
            'Tipos de actividad',
            'Creó el tipo de actividad «' . $tipo->nombre . '».'
        );

        return redirect()->route('configuracion.index')
            ->with('success', 'Tipo de actividad creado correctamente.');
    }

    public function cambiarEstadoTipo(TipoActividad $tipo)
    {
        $this->soloAdministrador();

        if ($tipo->activo && TipoActividad::where('activo', true)->count() <= 1) {
            return redirect()->route('configuracion.index')
                ->with('error', 'Debe quedar al menos un tipo de actividad activo para clasificar las actividades.');
        }

        $tipo->activo = !$tipo->activo;
        $tipo->save();

        Bitacora::registrar(
            'Cambio de estado',
            'Tipos de actividad',
            ($tipo->activo ? 'Activó' : 'Desactivó') . ' el tipo de actividad «' . $tipo->nombre . '».'
        );

        return redirect()->route('configuracion.index')
            ->with('success', 'Tipo de actividad ' . ($tipo->activo ? 'activado' : 'desactivado') . '.');
    }

    public function probarCorreo()
    {
        $this->soloAdministrador();

        $destinatarios = collect(explode(',', (string) Configuracion::obtener('alertas_correo_destinatarios', '')))
            ->map(fn ($correo) => trim($correo))
            ->filter(fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values();

        if ($destinatarios->isEmpty()) {
            $destinatarios = Usuario::where('rol', 'Administrador')
                ->where('estado', true)
                ->whereNotNull('email')
                ->pluck('email')
                ->map(fn ($correo) => trim((string) $correo))
                ->filter(fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL))
                ->unique()
                ->values();
        }

        if ($destinatarios->isEmpty()) {
            return redirect()->route('configuracion.index')
                ->with('error', 'No hay destinatarios configurados ni administradores activos con correo registrado.');
        }

        try {
            Mail::to($destinatarios->all())->send(new AlertaMail(
                'Correo de prueba',
                'Este es un correo de prueba del sistema DAS. Si lo recibiste, el envío de alertas está funcionando.',
                null,
                now()->format('m/Y')
            ));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('configuracion.index')
                ->with('error', 'No se pudo enviar el correo. Revisa el servidor de correo configurado (variables MAIL_*).');
        }

        Bitacora::registrar(
            'Prueba',
            'Configuración',
            'Envió un correo de prueba a ' . $destinatarios->count() . ' destinatario(s).'
        );

        return redirect()->route('configuracion.index')
            ->with('success', 'Correo de prueba enviado a ' . $destinatarios->implode(', ') . '.');
    }

    private function codigoDisponible(string $nombre): string
    {
        $base = Str::limit(Str::slug($nombre, '_') ?: 'tipo', 24, '');
        $codigo = $base;
        $contador = 2;

        while (TipoActividad::where('codigo', $codigo)->exists()) {
            $codigo = $base . '_' . $contador;
            $contador++;
        }

        return $codigo;
    }
}
