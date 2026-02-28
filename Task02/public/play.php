<?php

require __DIR__ . '/../src/database.php';

$title = 'Играть — Арифметическая прогрессия';
$currentPage = 'play';

$gameStarted = false;
$playerName = '';
$progression = [];
$hiddenIndex = 0;
$hiddenValue = 0;
$step = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'start') {
    $playerName = trim($_POST['player_name'] ?? '');

    if ($playerName !== '') {
        $gameData = generateProgression();
        $progression = $gameData['progression'];
        $hiddenIndex = $gameData['hiddenIndex'];
        $hiddenValue = $gameData['hiddenValue'];
        $step = $gameData['step'];
        $gameStarted = true;
    }
}

require __DIR__ . '/templates/header.php';
require __DIR__ . '/templates/play.html.php';
require __DIR__ . '/templates/footer.php';