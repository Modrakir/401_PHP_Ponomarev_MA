<?php

// Для встроенного PHP-сервера: отдаём статические файлы напрямую
if (PHP_SAPI === 'cli-server') {
    $url  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $url;
    if ($url !== '/' && is_file($file)) {
        return false;
    }
}

require __DIR__ . '/../vendor/autoload.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Slim\Factory\ServerRequestCreatorFactory;

$app = AppFactory::create();

// ← ЭТО КЛЮЧЕВОЕ ИСПРАВЛЕНИЕ
$app->setBasePath('');

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

/* ───────────────────────── helpers ───────────────────────── */

function getDB(): PDO
{
    $dbDir  = __DIR__ . '/../db';
    $dbPath = $dbDir . '/game.db';

    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS games (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            player_name     TEXT    NOT NULL,
            created_at      TEXT    NOT NULL,
            progression     TEXT    NOT NULL,
            step_value      INTEGER NOT NULL,
            hidden_position INTEGER NOT NULL,
            hidden_number   INTEGER NOT NULL,
            player_answer   INTEGER DEFAULT NULL,
            is_correct      INTEGER DEFAULT NULL
        )
    ');

    return $pdo;
}

function jsonResponse(Response $response, array $data, int $status = 200): Response
{
    $response->getBody()->write(json_encode($data, JSON_UNESCAPED_UNICODE));
    return $response
        ->withHeader('Content-Type', 'application/json')
        ->withStatus($status);
}

/* ───────────────────────── routes ───────────────────────── */

// GET / — отдаём index.html
$app->get('/', function (Request $request, Response $response) {
    $htmlFile = __DIR__ . '/index.html';
    if (is_file($htmlFile)) {
        $response->getBody()->write(file_get_contents($htmlFile));
        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
    $response->getBody()->write('index.html not found');
    return $response->withStatus(404);
});

// GET /games — все игры
$app->get('/games', function (Request $request, Response $response) {
    $db    = getDB();
    $stmt  = $db->query('SELECT * FROM games ORDER BY created_at DESC');
    $games = $stmt->fetchAll();

    foreach ($games as &$g) {
        $g['progression'] = json_decode($g['progression']);
    }
    unset($g);

    return jsonResponse($response, $games);
});

// GET /games/{id} — конкретная игра
$app->get('/games/{id}', function (Request $request, Response $response, array $args) {
    $db   = getDB();
    $stmt = $db->prepare('SELECT * FROM games WHERE id = ?');
    $stmt->execute([$args['id']]);
    $game = $stmt->fetch();

    if (!$game) {
        return jsonResponse($response, ['error' => 'Game not found'], 404);
    }

    $game['progression'] = json_decode($game['progression']);
    return jsonResponse($response, $game);
});

// POST /games — новая игра
$app->post('/games', function (Request $request, Response $response) {
    $data       = $request->getParsedBody() ?? [];
    $playerName = trim($data['player_name'] ?? 'Аноним');

    if ($playerName === '') {
        $playerName = 'Аноним';
    }

    $start = rand(1, 100);
    $step  = rand(1, 20);

    $progression = [];
    for ($i = 0; $i < 10; $i++) {
        $progression[] = $start + $step * $i;
    }

    $hiddenPos = rand(0, 9);
    $hiddenNum = $progression[$hiddenPos];

    $db   = getDB();
    $stmt = $db->prepare(
        'INSERT INTO games (player_name, created_at, progression, step_value,
                            hidden_position, hidden_number)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $playerName,
        date('Y-m-d H:i:s'),
        json_encode($progression),
        $step,
        $hiddenPos,
        $hiddenNum,
    ]);

    $gameId = (int) $db->lastInsertId();

    $display = $progression;
    $display[$hiddenPos] = '..';

    return jsonResponse($response, [
        'id'              => $gameId,
        'progression'     => $display,
        'hidden_position' => $hiddenPos,
    ], 201);
});

// POST /step/{id} — ответ игрока
$app->post('/step/{id}', function (Request $request, Response $response, array $args) {
    $data   = $request->getParsedBody() ?? [];
    $answer = (int) ($data['answer'] ?? 0);
    $gameId = (int) $args['id'];

    $db   = getDB();
    $stmt = $db->prepare('SELECT * FROM games WHERE id = ?');
    $stmt->execute([$gameId]);
    $game = $stmt->fetch();

    if (!$game) {
        return jsonResponse($response, ['error' => 'Game not found'], 404);
    }

    $isCorrect = ($answer === (int) $game['hidden_number']) ? 1 : 0;

    $stmt = $db->prepare('UPDATE games SET player_answer = ?, is_correct = ? WHERE id = ?');
    $stmt->execute([$answer, $isCorrect, $gameId]);

    return jsonResponse($response, [
        'is_correct'       => (bool) $isCorrect,
        'hidden_number'    => (int) $game['hidden_number'],
        'hidden_position'  => (int) $game['hidden_position'],
        'full_progression' => json_decode($game['progression'], true),
        'player_answer'    => $answer,
    ]);
});

$app->run();