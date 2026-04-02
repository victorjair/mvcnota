<form id="form-nota" method="post" action="/nota/generar" class="form">
    <h1 align="left">NÚMERO DE QUINCENA PARA CÁLCULO DE NOTA TÉCNICA BACHILLERES</h1>

    <?php include ROOT . '/app/Views/_partials/select_quincena.php'; ?>

    <div align="center">
        <input type="submit" name="Submit" value="GenerarNota" />
    </div>
</form>
