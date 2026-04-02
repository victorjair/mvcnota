<div class="card">
    <div class="card-header">
        <div class="card-header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div>
            <h2>Resultado — Nota Técnica</h2>
            <p>Proceso de generación de hojaiCP</p>
        </div>
    </div>
    <div class="card-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <div><strong>Error al generar la nota</strong><?= htmlspecialchars($error) ?></div>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <div>
                    <strong>Nota Técnica Generada Correctamente</strong>
                    <?php if (!empty($quincena)): ?>
                        Quincena procesada: <strong><?= htmlspecialchars($quincena) ?></strong>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <a href="/nota" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Generar otra quincena
        </a>
    </div>
</div>
