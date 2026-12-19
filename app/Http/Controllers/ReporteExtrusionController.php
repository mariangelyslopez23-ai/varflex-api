<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\ReporteExtrusion;
use App\Models\Material;
use App\Models\EntradaMateriaPrima;
use Illuminate\Http\Request;
use App\Services\GoogleDriveService;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteExtrusionController extends Controller
{
    public function create(OrdenProduccion $orden)
    {
        $reporte = ReporteExtrusion::firstOrNew(['orden_id' => $orden->id]);
        
        // Materiales con su stock disponible
        $materiales = Material::where('activo', true)
            ->orderBy('tipo')
            ->orderBy('marca')
            ->orderBy('codigo')
            ->get()
            ->map(function ($mat) {
                // Calculamos el stock sumando las entradas de ese material
                $stock = EntradaMateriaPrima::where('material_id', $mat->id)->sum('cantidad_kg');
                $mat->stock_disponible = $stock;
                return $mat;
            });
        
        $operadores = \App\Models\Operador::where('activo', true)->get();
        
        return view('registro_diario.create', compact('orden', 'reporte', 'materiales', 'operadores'));
    }

    public function store(Request $request, OrdenProduccion $orden)
    {
        // 1. Guardamos los datos generales del turno (con fecha automática)
        $reporte = ReporteExtrusion::updateOrCreate(
            ['orden_id' => $orden->id],
            array_merge(
                $request->except(['filas', 'bobinas', 'total_bobinas', '_token']),
                ['fecha' => now()->toDateString()]
            )
        );

        // 2. Actualizar la cantidad producida en la Orden principal
        if ($request->filled('total_bobinas')) {
            $orden->update([
                'cantidad_producida_kg' => $request->total_bobinas,
                'estado' => 'en_proceso'
            ]);
        }

        return redirect()->route('ordenes.index')->with('success', 'Registro diario guardado correctamente.');
    }


    public function subirReporte(int $ordenId, GoogleDriveService $drive)
{
    $orden = \App\Models\OrdenProduccion::with(['cliente', 'tipoProducto', 'maquina'])->findOrFail($ordenId);
    $reporte = \App\Models\ReporteExtrusion::where('orden_id', $ordenId)->first();
    
    $pdf = Pdf::loadView('reportes.pdf', compact('orden', 'reporte'));
    $nombreArchivo = 'reporte-' . $orden->folio . '.pdf';
    
    $rutaTemporal = storage_path('app/temp/' . $nombreArchivo);
    if (!is_dir(storage_path('app/temp'))) {
        mkdir(storage_path('app/temp'), 0755, true);
    }
    $pdf->save($rutaTemporal);
    
    $fileId = $drive->uploadFile($rutaTemporal, $nombreArchivo);
    
    unlink($rutaTemporal);
    
    return response()->json([
        'message' => 'Reporte subido a Google Drive',
        'file_id' => $fileId,
        'url' => "https://drive.google.com/file/d/{$fileId}/view",
    ]);
}

}