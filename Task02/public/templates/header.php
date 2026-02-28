<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Арифметическая прогрессия') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header>
    <h1>Арифметическая прогрессия</h1>
    <p>Определите пропущенное число в прогрессии</p>
</header>
<nav>
    <a href="/" class="<?= ($currentPage ?? '') === 'index' ? 'active' : '' ?>">Главная</a>
    <a href="/play.php" class="<?= ($currentPage ?? '') === 'play' ? 'active' : '' ?>">Играть</a>
    <a href="/history.php" class="<?= ($currentPage ?? '') === 'history' ? 'active' : '' ?>">История</a>
</nav>
<div class="container">