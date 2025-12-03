<div class="container mt-3">
	<h4>Descarga de Reportes (Docente)</h4>
	<p>Descargar listado filtrado por título de contenido.</p>
	<form method="GET" action="{{ route('docente.reportes.dashboard') }}">
		<input type="hidden" name="export" value="1">
		<button class="btn btn-success">Descargar CSV</button>
	</form>
</div>