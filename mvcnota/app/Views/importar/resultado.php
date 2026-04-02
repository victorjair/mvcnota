<div class="card">
    <div class="card-header">
        <div class="card-header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        </div>
        <div>
            <h2>Resultado — Importación</h2>
            <p>Procesamiento del archivo Excel de Hoja I</p>
        </div>
    </div>
    <div class="card-body">

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <div><strong>Error en la importación</strong><?= htmlspecialchars($error) ?></div>
            </div>
        <?php else: ?>

            <?php if (isset($porcentaje)): ?>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width:<?= (int)$porcentaje ?>%"></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errores)): ?>
                <div class="alert alert-error">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        <strong>Se encontraron <?= count($errores) ?> error(es)</strong>
                        <?php foreach ($errores as $e): ?>
                            <div style="margin-top:.3rem; font-size:.82rem;"><?= htmlspecialchars($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div><strong>Hoja I importada correctamente</strong>Todos los registros fueron procesados sin errores.</div>
                </div>
            <?php endif; ?>

        <?php endif; ?>

        <a href="/importar" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Importar otra quincena
        </a>
    </div>
</div>
