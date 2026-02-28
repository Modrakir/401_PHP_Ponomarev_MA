<div class="card">
    <h2>Результат</h2>

    <p>Игрок: <strong><?= htmlspecialchars($playerName) ?></strong></p>

    <?php if ($isCorrect): ?>
        <div class="result-message win">
            ✓ Правильно! Поздравляем!
        </div>
    <?php else: ?>
        <div class="result-message loss">
            ✗ Неправильно! Ваш ответ: <?= $playerAnswer ?>.
            Правильный ответ: <?= $hiddenValue ?>.
        </div>
    <?php endif; ?>

    <p style="text-align: center; margin-bottom: 10px; font-weight: 600;">Полная прогрессия:</p>
    <div class="progression-display">
        <?php foreach ($progression as $i => $value): ?>
            <?php if ($i === $hiddenIndex): ?>
                <div class="progression-item <?= $isCorrect ? 'correct' : 'wrong' ?>">
                    <?= $value ?>
                </div>
            <?php else: ?>
                <div class="progression-item"><?= $value ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <div class="actions">
        <a href="/play.php" class="btn btn-primary">Играть ещё</a>
        <a href="/history.php" class="btn btn-secondary">История игр</a>
        <a href="/" class="btn btn-secondary">На главную</a>
    </div>
</div>