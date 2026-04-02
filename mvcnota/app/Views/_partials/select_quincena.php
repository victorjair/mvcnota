<?php
$anios   = range(2009, 2030);
$numeros = array_map(fn($n) => str_pad($n, 2, '0', STR_PAD_LEFT), range(1, 24));
$anioActual = date('Y');
?>
<div class="quincena-grid">
    <div class="form-group">
        <label for="anual">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Año fiscal
        </label>
        <select name="anual" id="anual" class="form-select">
            <?php foreach ($anios as $a): ?>
                <option value="<?= $a ?>" <?= (isset($anualSeleccionado) ? $anualSeleccionado == $a : $a == $anioActual) ? 'selected' : '' ?>>
                    <?= $a ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="numero">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Número de quincena
        </label>
        <select name="numero" id="numero" class="form-select">
            <?php foreach ($numeros as $n): ?>
                <option value="<?= $n ?>" <?= (isset($numeroSeleccionado) && $numeroSeleccionado === $n) ? 'selected' : '' ?>>
                    Quincena <?= $n ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
