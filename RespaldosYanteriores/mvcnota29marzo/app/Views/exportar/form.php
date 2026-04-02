<?php
/**
 * Vista genérica de formulario para todas las opciones de exportación.
 * Variables requeridas:
 *   $titulo   – Título del formulario
 *   $accion   – URL de POST destino
 *   $boton    – Texto del botón
 */
?>
<form id="form-exportar" method="post" action="<?= htmlspecialchars($accion) ?>" class="form">
    <h1 align="left"><?= htmlspecialchars($titulo) ?></h1>
    <p align="left">&nbsp;</p>

    <?php include ROOT . '/app/Views/_partials/select_quincena.php'; ?>

    <div align="center">
        <input type="submit" name="Submit" value="<?= htmlspecialchars($boton) ?>" />
    </div>
</form>
