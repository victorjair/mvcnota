<?php
/**
 * Partial reutilizable: selector de AÑO y NÚMERO DE QUINCENA.
 * Se incluye con: include ROOT . '/app/Views/_partials/select_quincena.php';
 * Variables disponibles (opcionales):
 *   $anualSeleccionado  – año pre-seleccionado
 *   $numeroSeleccionado – número de quincena pre-seleccionado
 */
$anios   = range(2009, 2030);
$numeros = array_map(fn($n) => str_pad($n, 2, '0', STR_PAD_LEFT), range(1, 24));
?>
<h1 align="left">AÑO
    <select name="anual" id="anual">
        <?php foreach ($anios as $a): ?>
            <option value="<?= $a ?>" <?= (isset($anualSeleccionado) && $anualSeleccionado == $a) ? 'selected' : '' ?>>
                <?= $a ?>
            </option>
        <?php endforeach; ?>
    </select>

    NÚMERO
    <select name="numero" id="numero">
        <?php foreach ($numeros as $n): ?>
            <option value="<?= $n ?>" <?= (isset($numeroSeleccionado) && $numeroSeleccionado === $n) ? 'selected' : '' ?>>
                <?= $n ?>
            </option>
        <?php endforeach; ?>
    </select>
</h1>
