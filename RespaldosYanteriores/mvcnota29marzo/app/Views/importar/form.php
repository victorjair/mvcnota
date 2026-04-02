<form action="/importar/procesar" method="post" enctype="multipart/form-data"
      style="text-align:center" class="form">

    <fieldset>
        <legend><b>Importar Hoja I</b></legend>

        <h1>Seleccione el archivo Excel (.xlsx):</h1>

        <input type="file" name="filename" accept=".xlsx,.xls" required /><br /><br />

        <?php include ROOT . '/app/Views/_partials/select_quincena.php'; ?>

        <br />
        <input type="submit" name="submit" value="Subir hoja i" /><br /><br />
    </fieldset>

</form>
