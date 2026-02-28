<div class="card">
    <h2>Игра</h2>

    <?php if (!$gameStarted): ?>
        <form method="post" action="/play.php">
            <div class="form-group">
                <label for="player_name">Введите ваше имя:</label>
                <input type="text" id="player_name" name="player_name" required
                       placeholder="Ваше имя" autofocus>
            </div>
            <button type="submit" name="action" value="start" class="btn btn-primary">
                Начать
            </button>
        </form>
    <?php else: ?>
        <p>Игрок: <strong><?= htmlspecialchars($playerName) ?></strong></p>

        <div class="progression-display">
            <?php foreach ($progression as $i => $value): ?>
                <?php if ($i === $hiddenIndex): ?>
                    <div class="progression-item hidden">?</div>
                <?php else: ?>
                    <div class="progression-item"><?= $value ?></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <form method="post" action="/result.php">
            <input type="hidden" name="player_name" value="<?= htmlspecialchars($playerName) ?>">
            <input type="hidden" name="progression" value="<?= htmlspecialchars(implode(',', $progression)) ?>">
            <input type="hidden" name="hidden_index" value="<?= $hiddenIndex ?>">
            <input type="hidden" name="hidden_value" value="<?= $hiddenValue ?>">
            <input type="hidden" name="step" value="<?= $step ?>">

            <div class="form-group">
                <label for="answer">Какое число пропущено?</label>
                <input type="number" id="answer" name="answer" required
                       placeholder="Введите число" autofocus>
            </div>
            <button type="submit" class="btn btn-success">Ответить</button>
        </form>
    <?php endif; ?>
</div>