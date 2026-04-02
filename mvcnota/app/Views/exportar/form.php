<?php
// Mapeo de íconos SVG por tipo de exportación
$iconos = [
    'HojaI Con Plan'     => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
    'HojaI Sin Plan'     => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
    'Estado de Origen'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
    'Netos'              => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    'Plantilla CFDI'     => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
    'Plantilla × Persona'=> '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
    'Carátula'           => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
    'Validaciones'       => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
];
$iconoSVG = '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>';
foreach ($iconos as $key => $svg) {
    if (str_contains($titulo ?? '', $key)) { $iconoSVG = $svg; break; }
}
?>
<div class="card">
    <div class="card-header">
        <div class="card-header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $iconoSVG ?></svg>
        </div>
        <div>
            <h2><?= htmlspecialchars($titulo ?? 'Exportar') ?></h2>
            <p>Selecciona el período y descarga el archivo Excel</p>
        </div>
    </div>
    <div class="card-body">
        <form id="form-exportar" method="post" action="<?= htmlspecialchars($accion) ?>">
            <?php include ROOT . '/app/Views/_partials/select_quincena.php'; ?>
            
			
			<?php if (str_contains($accion, 'plantilla-per')): ?>
            <div class="form-group" style="margin-bottom:1rem;">
                <label for="rfc" style="display:block;font-weight:600;margin-bottom:.4rem;">RFC del Empleado</label>
                <input type="text" id="rfc" name="rfc" required
                       placeholder="Ej. XAXX010101000"
                       style="width:100%;padding:.5rem .75rem;border:1px solid #d1d5db;border-radius:.5rem;font-size:1rem;text-transform:uppercase;"
                       oninput="this.value=this.value.toUpperCase()">
            </div>
            <?php endif; ?>
          			
			
			
			<div class="btn-action-row">
                <button type="submit" id="btn-exportar" class="btn-primary">
                    <svg id="btn-icon-download" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <svg id="btn-icon-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:none;animation:spin 1s linear infinite;"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                    <span id="btn-texto"><?= htmlspecialchars($boton ?? 'Exportar') ?></span>
                </button>
            </div>
        </form>

        <style>
            @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        </style>

				<script>
		document.getElementById('form-exportar').addEventListener('submit', function() {
			const btn      = document.getElementById('btn-exportar');
			const iconDown = document.getElementById('btn-icon-download');
			const iconSpin = document.getElementById('btn-icon-spin');
			const texto    = document.getElementById('btn-texto');

			// Cambiar a estado "Procesando..."
			btn.disabled           = true;
			iconDown.style.display = 'none';
			iconSpin.style.display = 'inline-block';
			texto.textContent      = 'Procesando...';

			// Borrar cookie previa
			document.cookie = 'descarga_lista=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/';

			// Vigilar cada 500ms si el servidor puso la cookie
			const intervalo = setInterval(function() {
				if (document.cookie.split(';').some(c => c.trim().startsWith('descarga_lista='))) {
					document.cookie = 'descarga_lista=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/';
					clearInterval(intervalo);
					restaurar();
				}
			}, 500);

			// Seguridad: restaurar máximo a los 2 minutos
			setTimeout(function() {
				clearInterval(intervalo);
				restaurar();
			}, 120000);

			function restaurar() {
				btn.disabled           = false;
				iconDown.style.display = 'inline-block';
				iconSpin.style.display = 'none';
				texto.textContent      = '<?= htmlspecialchars($boton ?? 'Exportar') ?>';
			}
		});
		</script>
			
			
			
			
			
        </form>
    </div>
</div>
