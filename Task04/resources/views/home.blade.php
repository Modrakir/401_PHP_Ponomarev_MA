@extends('layout')

@section('content')
    <h1>Арифметическая прогрессия</h1>
    <p>Вам будет показан ряд из 10 чисел, образующих арифметическую прогрессию.
        Одно из чисел скрыто — угадайте его!</p>

    @if(session('error'))
        <div class="error-msg">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error-msg">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('game.start') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="player_name">Введите ваше имя:</label>
            <input type="text"
                   id="player_name"
                   name="player_name"
                   placeholder="Имя игрока"
                   value="{{ old('player_name') }}"
                   required>
        </div>
        <button type="submit">Начать игру</button>
    </form>
@endsection
