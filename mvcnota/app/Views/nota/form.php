<div class="card">
    <div class="card-header">
        <div class="card-header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div>
            <h2>Generar Nota Técnica</h2>
            <p>Calcula la hojaiCP a partir de los datos de nómina (hojaI)</p>
        </div>
    </div>
    <div class="card-body">
        <form id="form-nota" method="post" action="/nota/generar">
            <?php include ROOT . '/app/Views/_partials/select_quincena.php'; ?>
            <div class="btn-action-row">
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    Generar Nota Técnica
                </button>
            </div>
        </form>
    </div>
</div>
