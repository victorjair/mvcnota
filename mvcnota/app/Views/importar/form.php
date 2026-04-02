<div class="card">
    <div class="card-header">
        <div class="card-header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        </div>
        <div>
            <h2>Importar Hoja I (ISP)</h2>
            <p>Carga el archivo Excel de nómina para la quincena seleccionada</p>
        </div>
    </div>
    <div class="card-body">
        <form action="/importar/procesar" method="post" enctype="multipart/form-data">

            <div class="upload-zone">
                <input type="file" name="filename" accept=".xlsx,.xls" required />
                <div class="upload-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                </div>
                <h3>Arrastra el archivo aquí</h3>
                <p>o haz clic para seleccionar &nbsp;&mdash;&nbsp; <strong>.xlsx</strong> o <strong>.xls</strong></p>
                <div class="upload-filename"></div>
            </div>

            <?php include ROOT . '/app/Views/_partials/select_quincena.php'; ?>

            <div class="btn-action-row">
                <button type="submit" name="submit" class="btn-primary btn-upload">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Importar Hoja I
                </button>
            </div>

        </form>
    </div>
</div>
