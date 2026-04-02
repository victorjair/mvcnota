<div align="center">
    <h3>Procesando archivo...</h3>

    <?php if (!empty($error)): ?>
        <b style="color:red">❌ <?= htmlspecialchars($error) ?></b>
    <?php else: ?>

        <!-- Barra de progreso (se actualiza vía JS en streaming) -->
        <div style="width:80%;margin:auto;background:#ccc">
            <div id="barra" style="width:<?= (int)$porcentaje ?>%;background:#28a745;color:#fff;text-align:center">
                <?= (int)$porcentaje ?>%
            </div>
        </div>
        <br />

        <?php if (!empty($errores)): ?>
            <h3 style="color:red">Errores encontrados:</h3>
            <?php foreach ($errores as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        <?php else: ?>
            <b style="color:green">✅ Hoja I Importada Correctamente</b>
        <?php endif; ?>

    <?php endif; ?>

    <br /><br />
    <a href="/importar">← Importar otra quincena</a>
</div>
