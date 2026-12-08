<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Relación de mobiliario y equipo de cómputo</title>
<style>
  @page { size: A4 landscape; margin: 10mm; }
  * { box-sizing: border-box; }
  body { font-family: Arial, Helvetica, sans-serif; font-size: 9pt; color: #000; margin: 0; background: #e5e7eb; }
  .print-bar { position: sticky; top: 0; background: #fff; padding: 10px 16px; display: flex; gap: 10px; border-bottom: 1px solid #d1d5db; z-index: 5; }
  .print-bar a, .print-bar button { font: inherit; padding: 8px 14px; border: 1px solid #1d4ed8; background: #1d4ed8; color: #fff; border-radius: 6px; cursor: pointer; text-decoration: none; }
  .print-bar a { background: #fff; color: #1d4ed8; }
  .sheet { background: #fff; width: 297mm; min-height: 210mm; margin: 12px auto; padding: 10mm; }
  .encabezado { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
  .encabezado img { height: 18mm; width: auto; }
  .encabezado h1 { flex: 1; text-align: center; font-size: 13pt; margin: 0 10px; }
  .meta { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
  .meta td { padding: 3px 6px; font-size: 9pt; }
  .meta .k { font-weight: bold; width: 90px; }
  .meta .v { border-bottom: 1px solid #000; }
  .meta .fecha-k { text-align: right; font-weight: bold; }
  table.lista { width: 100%; border-collapse: collapse; table-layout: fixed; }
  table.lista th { background: #d9d9d9; border: 1px solid #000; padding: 4px; font-size: 8pt; text-transform: uppercase; }
  table.lista td { border: 1px solid #000; padding: 4px; font-size: 8pt; vertical-align: top; word-wrap: break-word; }
  table.lista thead { display: table-header-group; }
  tr { page-break-inside: avoid; }
  .c-id { width: 4%; text-align: center; } .c-act { width: 15%; } .c-cla { width: 15%; }
  .c-des { width: 30%; } .c-ubi { width: 12%; } .c-est { width: 9%; text-align: center; } .c-obs { width: 15%; }
  .firmas { display: flex; justify-content: space-between; gap: 30px; margin-top: 50px; page-break-inside: avoid; }
  .firma { flex: 1; text-align: center; font-size: 8.5pt; }
  .firma .linea { border-top: 1px solid #000; padding-top: 4px; margin-top: 40px; }
  .firma strong { display: block; }
  @media print { body { background: #fff; } .print-bar { display: none; } .sheet { margin: 0; padding: 0; width: auto; min-height: 0; } }
</style>
</head>
<body>
<div class="print-bar">
  <a href="{{ route('revision.select', $resguardo->FkId_Periodo) }}">← Volver</a>
  <button onclick="window.print()">Imprimir</button>
</div>

@php
  $emp = $resguardo->empleado;
  $nombreEmp = mb_strtoupper(trim($emp->Nombre.' '.$emp->Apellido_Paterno.' '.($emp->Apellido_Materno ?? '')));
  $estados = ['Bien' => 'BUENO', 'Reparacion' => 'EN REPARACIÓN', 'Dañado' => 'DAÑADO', 'Obsoleto' => 'OBSOLETO'];
@endphp

<div class="sheet">
  <div class="encabezado">
    <img src="{{ asset('img/logo-tecnologico.png') }}" alt="Tecnológico Superior de Jalisco">
    <h1>RELACIÓN DE MOBILIARIO Y EQUIPO DE CÓMPUTO</h1>
    <img src="{{ asset('img/logo-tecnm.png') }}" alt="Logo institucional">
  </div>

  <table class="meta">
    <tr><td class="k">RESPONSABLE</td><td class="v">{{ $nombreEmp }}</td><td></td><td class="fecha-k">FECHA</td><td class="v" style="width:110px">{{ \Carbon\Carbon::parse($resguardo->Fecha_Firma ?? now())->format('d/m/Y') }}</td></tr>
    <tr><td class="k">PUESTO</td><td class="v">{{ mb_strtoupper($emp->puesto->Nombre ?? '') }}</td><td colspan="3"></td></tr>
    <tr><td class="k">ÁREA</td><td class="v">{{ mb_strtoupper($emp->area->Nombre ?? '') }}</td><td colspan="3"></td></tr>
  </table>

  <table class="lista">
    <thead>
      <tr>
        <th class="c-id">Id</th><th class="c-act">No. Activo</th><th class="c-cla">Clasificación del bien</th>
        <th class="c-des">Descripción</th><th class="c-ubi">Ubicación</th><th class="c-est">Estado del bien</th><th class="c-obs">Observaciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($resguardo->articulos as $i => $it)
        @php $a = $it->articulo; @endphp
        <tr>
          <td class="c-id">{{ $i + 1 }}</td>
          <td>{{ $a->Codigo_Barras ?: ($a->N_Serie ?: 'SIN ETIQUETA') }}</td>
          <td>{{ mb_strtoupper($a->categoria->Nombre ?? '') }}</td>
          <td>{{ mb_strtoupper(collect([
              $a->Descripcion,
              $a->marca ? 'MARCA: '.$a->marca->Nombre : null,
              $a->modelo ? 'MODELO: '.$a->modelo->Nombre : null,
              $a->N_Serie ? 'S: '.$a->N_Serie : null,
            ])->filter()->implode(', ')) }}</td>
          <td>{{ mb_strtoupper($a->ubicacion->Nombre ?? '') }}</td>
          <td class="c-est">{{ $estados[$a->Estado] ?? mb_strtoupper($a->Estado) }}</td>
          <td>{{ $a->Comentarios ?: $a->Notas }}@if($it->Comentarios) {{ $a->Comentarios || $a->Notas ? '· ' : '' }}{{ $it->Comentarios }}@endif @if(!$it->Revisado) · NO REVISADO @endif</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="firmas">
    <div class="firma"><div class="linea"><strong>ENLACE PATRIMONIO</strong>FRIDA BARBA GUTIERREZ</div></div>
    <div class="firma"><div class="linea"><strong>{{ mb_strtoupper($emp->puesto->Nombre ?? 'RESPONSABLE') }}</strong>{{ $nombreEmp }}</div></div>
    <div class="firma"><div class="linea"><strong>DIRECTORA DE LA UNIDAD ACADEMICA LAGOS DE MORENO</strong>MA. EUGENIA AMADOR MURGUIA</div></div>
  </div>
</div>
</body>
</html>