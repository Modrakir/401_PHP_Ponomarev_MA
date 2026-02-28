<?php

require __DIR__ . '/../src/database.php';

$title = 'История игр — Арифметическая прогрессия';
$currentPage = 'history';

$pdo = getDatabase();
$games = getGameHistory($pdo);

require __DIR__ . '/templates/header.php';
require __DIR__ . '/templates/history.html.php';
require __DIR__ . '/templates/footer.php';