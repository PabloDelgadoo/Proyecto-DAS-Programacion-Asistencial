<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CumplimientoExport;
use App\Models\Consulta;
use App\Models\AsignacionHora;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class ExportacionController extends Controller
{
   private function obtenerAsignaciones(Request $request)
    {
        $query = AsignacionHora::with([
            'usuario.establecimientoAsignado'
        ]);

        if ($request->filled('establecimiento')) {
            $query->whereHas('usuario', function ($usuario) use ($request) {
                $usuario->where(
                    'establecimiento_id',
                    $request->establecimiento
                );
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
            ->get();
    }

    public function exportarPdf(Request $request)
    {
        $asignaciones = $this->obtenerAsignaciones($request);

        $pdf = Pdf::loadView('exportaciones.cumplimiento-pdf', [
            'asignaciones' => $asignaciones,
            'filtros' => $request->only([
                'establecimiento',
                'mes',
                'anio'
            ])
        ])->setPaper('a4', 'landscape');

        return $pdf->download('reporte-cumplimiento-das.pdf');
    }

    public function exportarExcel(Request $request)
    {
        $asignaciones = $this->obtenerAsignaciones($request);

        return Excel::download(
            new CumplimientoExport($asignaciones),
            'reporte-cumplimiento-das.xlsx'
        );
    }
}