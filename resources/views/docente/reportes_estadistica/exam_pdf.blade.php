<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>{{ $tituloExamen }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { font-size: 18px; margin-bottom: 4px }
    .meta { margin-bottom: 8px; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
    th { background: #f0f0f0; }
    .center { text-align: center; }
  </style>
</head>
<body>
  <h1>{{ $tituloExamen }}</h1>
  <div class="meta">
    <strong>Grado:</strong> {{ $gradoName }} &nbsp;&nbsp; <strong>Sección:</strong> {{ $seccionName }}
  </div>

  <table>
    <thead>
      <tr>
        <th>Nombres y Apellidos</th>
        <th style="width:18%" class="center">Respuestas Buenas</th>
        <th style="width:18%" class="center">Respuestas Malas</th>
        <th style="width:12%" class="center">Nota Final</th>
      </tr>
    </thead>
    <tbody>
      @forelse($items as $r)
        <tr>
          <td>{{ optional($r->user->alumno)->nombres ?? optional($r->user)->name ?? '-' }}</td>
          <td class="center">{{ $r->__buenas ?? '-' }}</td>
          <td class="center">{{ $r->__malas ?? '-' }}</td>
          <td class="center">{{ $r->calificacion }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="center">No hay resultados</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div style="position: fixed; bottom: 12px; left: 0; right: 0; font-size:10px; color:#666; text-align:right;">
    Generado por: {{ $docenteName ?? '-' }} &nbsp;|&nbsp; Fecha: {{ $fecha ?? date('d/m/Y') }}
  </div>

</body>
</html>