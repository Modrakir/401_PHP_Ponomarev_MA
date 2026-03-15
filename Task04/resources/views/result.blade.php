@extends('layout')

@section('content')
    <h1>Результат</h1>

    @if($is_correct)
        <div class="success">
            ✅ Правильно, {{ $player_name }}! Число <strong>{{ $hidden_number }}</strong> — верный ответ!
        </div>
    @else
        <div class="error-msg">
            ❌ Неправильно, {{ $player_name }}!
            Вы ответили <strong>{{ $player_answer }}</strong>,
            а правильный ответ — <strong>{{ $hidden_number }}</strong>.
        </div>
    @endif

    <p>Полная прогрессия:</p>
    <div class="progression">
        @foreach($progression as $index => $number)
            @if($index === $hidden_position)
                <div class="number revealed">{{ $number }}</div>
            @else
                <div class="number">{{ $number }}</div>
            @endif
        @endforeach
    </div>

    <a href="{{ route('home') }}" class="btn-link">← Играть снова</a>
    &nbsp;|&nbsp;
    <a href="{{ route('history') }}" class="btn-link">📊 История игр</a>
@endsection
