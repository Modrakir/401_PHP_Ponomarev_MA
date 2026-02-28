<?php

require __DIR__ . '/../src/database.php';

$title = 'Результат — Арифметическая прогрессия';
$currentPage = 'play';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /play.php');
    exit;
}

$playerName = trim($_POST['player_name'] ?? '');
$progressionStr = $_POST['progression'] ?? '';
$hiddenIndex = (int) ($_POST['hidden_index'] ?? 0);
$hiddenValue = (int) ($_POST['hidden_value'] ?? 0);
$step = (int) ($_POST['step'] ?? 0);
$playerAnswer = (int) ($_POST['answer'] ?? 0);

$progression = array_map('intval', explode(',', $progressionStr));

$isCorrect = ($playerAnswer === $hiddenValue);
$result = $isCorrect ? 'win' : 'loss';

$pdo = getDatabase();
saveGameResult(
    $pdo,
    $playerName,
    $result,
    $progression,
    $hiddenValue,
    $hiddenIndex,
    $playerAnswer,
    $step
);

require __DIR__ . '/templates/header.php';
require __DIR__ . '/templates/result.html.php';
require __DIR__ . '/templates/footer.php';