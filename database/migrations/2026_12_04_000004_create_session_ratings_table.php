<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Задание 1.1: оценки сессий (session_ratings).
 * Участник (attendee) ставит оценку 1..5 и может оставить комментарий
 * к сессии, которую посещал. Дата и время оценки — rated_at.
 * 3НФ: все неключевые поля (rating, comment, rated_at) зависят только от
 * ключа id; один участник оценивает одну сессию один раз (unique).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_ratings', function (Blueprint $table) {
            $table->increments('id');
            // int(11) signed — такой же тип, как у id в таблицах дампа, иначе FK не создастся
            $table->integer('attendee_id');
            $table->integer('session_id');
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->dateTime('rated_at')->useCurrent();

            $table->unique(['attendee_id', 'session_id']);
            $table->foreign('attendee_id')->references('id')->on('attendees');
            $table->foreign('session_id')->references('id')->on('sessions');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE session_ratings ADD CONSTRAINT chk_session_ratings_rating CHECK (rating BETWEEN 1 AND 5)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('session_ratings');
    }
};
