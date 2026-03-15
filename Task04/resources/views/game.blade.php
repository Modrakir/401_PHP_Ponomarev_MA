@extends('layout')

@section('content')
    <h1>Игра — {{ $player_name }}</h1>
    <p>Определите скрытое число в арифметической прогрессии:</p>

    <div class="progression">
        @foreach($progression as $item)
            @if($item === '..')
                <div class="number hidden">{{ $item }}</div>
            @else
                <div class="number">{{ $item }}</div>
            @endif
        @endforeach
    </div>

    @if($errors->any())
        <div class="error-msg">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('game.answer') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="answer">Ваш ответ:</label>
            <input type="number"
                   id="answer"
                   name="answer"
                   placeholder="Введите число"
                   required
                   autofocus>
        </div>
        <button type="submit">Ответить</button>
    </form>
@endsection
