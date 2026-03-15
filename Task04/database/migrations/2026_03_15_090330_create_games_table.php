<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('player_name');
            $table->json('progression');          // массив из 10 чисел
            $table->integer('hidden_number');      // скрытое число
            $table->integer('hidden_position');    // позиция скрытого числа (0-9)
            $table->integer('step');               // шаг прогрессии
            $table->integer('player_answer')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();                  // created_at = дата игры
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
