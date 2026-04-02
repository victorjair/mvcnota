<div align="center">
    <?php if (!empty($error)): ?>
        <h3 style="color:red">❌ <?= htmlspecialchars($error) ?></h3>
    <?php elseif (!empty($mensaje)): ?>
        <h3 style="color:green">✅ <?= htmlspecialchars($mensaje) ?></h3>
        <?php if (!empty($quincena)): ?>
            <p>Quincena procesada: <strong><?= htmlspecialchars($quincena) ?></strong></p>
        <?php endif; ?>
    <?php endif; ?>

    <br>
    <a href="/nota">← Regresar</a>
</div>
