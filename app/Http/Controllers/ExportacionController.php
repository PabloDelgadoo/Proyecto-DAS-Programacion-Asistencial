<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AsignacionHora;
use App\Models\Bitacora;
use App\Models\Configuracion;
use App\Models\Establecimiento;
use App\Exports\CumplimientoExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class ExportacionController extends Controller
{
    private const MESES = [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    ];

    private function obtenerAsignaciones(Request $request)
    {
        abort_unless(
            Auth::user()?->rol === 'Administrador',
            403,
            'No tienes permiso para exportar reportes.'
        );

        $query = AsignacionHora::with([
            'usuario.establecimientoAsignado',
            'actividad.tipoActividad',
        ]);

        $establecimientoId = $request->input(
            'establecimiento_id',
            $request->input('establecimiento')
        );

        if (!empty($establecimientoId)) {
            $query->whereHas('usuario', function ($usuario) use ($establecimientoId) {
                $usuario->where('establecimiento_id', $establecimientoId);
            });
        }

        if ($request->filled('mes')) {
            $query->where('mes', $request->mes);
        }

        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        return $query
            ->orderByDesc('anio')
            ->orderByDesc('mes')
            ->get()
            ->values();
    }

    private function filtrosLegibles(Request $request): array
    {
        $establecimientoId = $request->input(
            'establecimiento_id',
            $request->input('establecimiento')
        );

        $establecimiento = !empty($establecimientoId)
            ? Establecimiento::find($establecimientoId)?->nombre
            : null;

        $mes = $request->filled('mes')
            ? (self::MESES[(int) $request->input('mes')] ?? null)
            : null;

        return [
            'establecimiento' => $establecimiento ?? 'Todos',
            'mes' => $mes ?? 'Todos',
            'anio' => $request->filled('anio') ? $request->input('anio') : 'Todos',
        ];
    }

    public function exportarPdf(Request $request)
    {
        $asignaciones = $this->obtenerAsignaciones($request);
        $umbrales = Configuracion::umbrales();

        Bitacora::registrar('Exportación', 'Reportes', 'Descargó el reporte de cumplimiento en PDF');

        $pdf = Pdf::loadView('Exportaciones.cumplimiento-pdf', [
            'asignaciones' => $asignaciones,
            'filtros' => $this->filtrosLegibles($request),
            'umbralAmarillo' => $umbrales['amarillo'],
            'umbralVerde' => $umbrales['verde'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('reporte-cumplimiento-das.pdf');
    }

    public function exportarExcel(Request $request)
    {
        $asignaciones = $this->obtenerAsignaciones($request);

        Bitacora::registrar('Exportación', 'Reportes', 'Descargó el reporte de cumplimiento en Excel');

        return Excel::download(
            new CumplimientoExport($asignaciones),
            'reporte-cumplimiento-das.xlsx'
        );
    }
}