<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class GameController extends Controller
{
    /**
     * Главная страница — форма ввода имени.
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Генерация прогрессии и показ игрового экрана.
     */
    public function start(Request $request)
    {
        $request->validate([
            'player_name' => 'required|string|max:255',
        ]);

        // Генерируем арифметическую прогрессию
        $first = rand(1, 50);
        $step  = rand(2, 20);

        $progression = [];
        for ($i = 0; $i < 10; $i++) {
            $progression[] = $first + $step * $i;
        }

        // Случайная позиция скрытого числа
        $hiddenPosition = rand(0, 9);
        $hiddenNumber   = $progression[$hiddenPosition];

        // Сохраняем данные игры в сессию (чтобы игрок не мог подсмотреть ответ)
        $request->session()->put('game', [
            'player_name'     => $request->player_name,
            'progression'     => $progression,
            'hidden_number'   => $hiddenNumber,
            'hidden_position' => $hiddenPosition,
            'step'            => $step,
        ]);

        // Формируем отображаемую прогрессию (одно число заменено на «..»)
        $displayProgression = $progression;
        $displayProgression[$hiddenPosition] = '..';

        return view('game', [
            'progression' => $displayProgression,
            'player_name' => $request->player_name,
        ]);
    }

    /**
     * Проверка ответа игрока.
     */
    public function answer(Request $request)
    {
        $request->validate([
            'answer' => 'required|integer',
        ]);

        $gameData = $request->session()->get('game');

        if (!$gameData) {
            return redirect('/')->with('error', 'Сессия истекла. Начните новую игру.');
        }

        $isCorrect = (int) $request->answer === $gameData['hidden_number'];

        // Сохраняем результат в базу данных
        Game::create([
            'player_name'     => $gameData['player_name'],
            'progression'     => $gameData['progression'],
            'hidden_number'   => $gameData['hidden_number'],
            'hidden_position' => $gameData['hidden_position'],
            'step'            => $gameData['step'],
            'player_answer'   => (int) $request->answer,
            'is_correct'      => $isCorrect,
        ]);

        // Очищаем данные игры из сессии
        $request->session()->forget('game');

        return view('result', [
            'is_correct'      => $isCorrect,
            'progression'     => $gameData['progression'],
            'hidden_number'   => $gameData['hidden_number'],
            'hidden_position' => $gameData['hidden_position'],
            'player_answer'   => (int) $request->answer,
            'player_name'     => $gameData['player_name'],
        ]);
    }

    /**
     * Просмотр истории игр.
     */
    public function history()
    {
        $games = Game::orderBy('created_at', 'desc')->get();
        return view('history', ['games' => $games]);
    }
}
