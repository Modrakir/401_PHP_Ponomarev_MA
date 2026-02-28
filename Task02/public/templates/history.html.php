<div class="card">
    <h2>История игр</h2>

    <?php if (empty($games)): ?>
        <div class="empty-state">
            <p>История игр пуста.</p>
            <a href="/play.php" class="btn btn-primary">Начать первую игру</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Игрок</th>
                <th>Дата</th>
                <th>Результат</th>
                <th>Скрытое число</th>
                <th>Ответ</th>
                <th>Прогрессия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($games as $game): ?>
                <tr>
                    <td><?= $game['id'] ?></td>
                    <td><?= htmlspecialchars($game['player_name']) ?></td>
                    <td><?= $game['game_date'] ?></td>
                    <td>
                        <?php if ($game['result'] === 'win'): ?>
                            <span class="badge badge-win">Верно</span>
                        <?php else: ?>
                            <span class="badge badge-loss">Ошибка</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $game['hidden_number'] ?></td>
                    <td><?= $game['player_answer'] ?? '—' ?></td>
                    <td style="font-size: 0.85em;"><?= htmlspecialchars($game['progression']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="actions">
            <a href="/play.php" class="btn btn-primary">Играть</a>
            <a href="/" class="btn btn-secondary">На главную</a>
        </div>
    <?php endif; ?>
</div>