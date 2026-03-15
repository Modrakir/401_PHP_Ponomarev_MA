@extends('layout')

@section('content')
    <h1>История игр</h1>

    @if($games->isEmpty())
        <p>Пока нет сыгранных игр.</p>
    @else
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Игрок</th>
                <th>Дата</th>
                <th>Прогрессия</th>
                <th>Скрытое число</th>
                <th>Ответ</th>
                <th>Результат</th>
            </tr>
            </thead>
            <tbody>
            @foreach($games as $game)
                <tr>
                    <td>{{ $game->id }}</td>
                    <td>{{ $game->player_name }}</td>
                    <td>{{ $game->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        @foreach($game->progression as $i => $num)
                            @if($i === $game->hidden_position)
                                <strong>[{{ $num }}]</strong>
                            @else
                                {{ $num }}
                            @endif
                            @if(!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $game->hidden_number }}</td>
                    <td>{{ $game->player_answer }}</td>
                    <td>
                        @if($game->is_correct)
                            <span class="correct">✅ Верно</span>
                        @else
                            <span class="incorrect">❌ Ошибка</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('home') }}" class="btn-link">← Новая игра</a>
@endsection
