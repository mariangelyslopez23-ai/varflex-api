<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Extrusión - {{ $orden->folio }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #030A8C; padding-bottom: 10px; }
        .header h1 { color: #030A8C; font-size: 20px; margin: 0; }
        .header p { color: #666; font-size: 11px; margin: 4px 0 0; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-table td { padding: 4px 8px; border: 1px solid #ddd; }
        .info-table td.label { background: #f5f5f5; font-weight: bold; width: 20%; }
        .section-title { background: #030A8C; color: #fff; padding: 6px 10px; font-size: 12px; font-weight: bold; margin: 15px 0 8px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table th { background: #4CC138; color: #fff; padding: 6px; border: 1px solid #ddd; font-size: 10px; }
        .data-table td { padding: 6px; border: 1px solid #ddd; text-align: center; }
        .totals-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .totals-table td { padding: 6px 10px; border: 1px solid #ddd; }
        .totals-table td.label { background: #f5f5f5; font-weight: bold; }
        .totals-table td.value { text-align: right; font-weight: bold; color: #030A8C; }
        .footer { position: fixed; bottom: 10px; width: 100%; text-align: center; font-size: 9px; color: #999; }
    </style>
</head>
<body>

    <div class="header">
        <h1>VARFLEX - Reporte de Extrusión</h1>
        <p>Orden N° {{ $orden->folio }} - {{ $orden->created_at->format('d/m/Y') }}</p>
    </div>

    {{-- Datos generales --}}
    <table class="info-table">
        <tr>
            <td class="label">Turno:</td>
            <td>{{ $reporte->turno ?? 'N/A' }}</td>
            <td class="label">Operador:</td>
            <td>{{ $reporte->operador_nombre ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Máquina:</td>
            <td>{{ $orden->maquina->nombre ?? 'N/A' }}</td>
            <td class="label">Producto:</td>
            <td>{{ $orden->tipoProducto->nombre ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Fecha:</td>
            <td>{{ $reporte->fecha ?? date('Y-m-d') }}</td>
            <td class="label">Horas Efectivas:</td>
            <td>{{ $reporte->horas_efectivas ?? 0 }} hrs</td>
        </tr>
        <tr>
            <td class="label">Hora Inicio:</td>
            <td>{{ $reporte->hora_inicio ?? 'N/A' }}</td>
            <td class="label">Hora Fin:</td>
            <td>{{ $reporte->hora_finalizacion ?? 'N/A' }}</td>
        </tr>
    </table>

    {{-- Consumo de materiales --}}
    <div class="section-title">CONSUMO DE MATERIA PRIMA</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Material Baja</th>
                <th>Kg Baja</th>
                <th>Material Lineal</th>
                <th>Kg Lineal</th>
                <th>Colorante</th>
                <th>Kg Colorante</th>
                <th>Kg Extrusora</th>
                <th>Kg Bobinas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $reporte->material_baja_id ?? '-' }}</td>
                <td>{{ $reporte->kg_mezcladora ?? 0 }}</td>
                <td>{{ $reporte->material_lineal_id ?? '-' }}</td>
                <td>{{ $reporte->kg_extrusora ?? 0 }}</td>
                <td>{{ $reporte->colorante_codigo ?? '-' }}</td>
                <td>{{ $reporte->kg_bobinas ?? 0 }}</td>
                <td>{{ $reporte->kg_mezcla_extrusora_total ?? 0 }}</td>
                <td>{{ $reporte->kg_mezcla_mezclador_total ?? 0 }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Totales --}}
    <div class="section-title">RESUMEN FINAL DEL TURNO</div>
    <table class="totals-table">
        <tr>
            <td class="label">Kg Polietileno Baja Total:</td>
            <td class="value">{{ number_format($reporte->kg_polietileno_baja_total ?? 0, 2) }} Kg</td>
            <td class="label">Sacos Baja:</td>
            <td class="value">{{ $reporte->sacos_baja_total ?? 0 }}</td>
        </tr>
        <tr>
            <td class="label">Kg Polietileno Lineal Total:</td>
            <td class="value">{{ number_format($reporte->kg_polietileno_lineal_total ?? 0, 2) }} Kg</td>
            <td class="label">Sacos Lineal:</td>
            <td class="value">{{ $reporte->sacos_lineal_total ?? 0 }}</td>
        </tr>
        <tr>
            <td class="label">Kg por Hora:</td>
            <td class="value">{{ number_format($reporte->kg_por_hora ?? 0, 2) }} Kg/h</td>
            <td class="label">Kg Mezcla Mezclador:</td>
            <td class="value">{{ number_format($reporte->kg_mezcla_mezclador_total ?? 0, 2) }} Kg</td>
        </tr>
        <tr>
            <td class="label">Kg Mezcla Extrusora:</td>
            <td class="value">{{ number_format($reporte->kg_mezcla_extrusora_total ?? 0, 2) }} Kg</td>
            <td class="label">Total Bobinas:</td>
            <td class="value">{{ number_format($orden->cantidad_producida_kg ?? 0, 2) }} Kg</td>
        </tr>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} - Varflex Empaques Flexibles
    </div>

</body>
</html>