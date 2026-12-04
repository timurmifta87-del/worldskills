<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Задание 1.1: оценки мероприятий (event_ratings).
 * Участник (attendee) ставит оценку 1..5 и может оставить комментарий
 * к мероприятию, которое посещал. Дата и время оценки — rated_at.
 * 3НФ: все неключевые поля (rating, comment, rated_at) зависят только от
 * ключа id; один участник оценивает одно мероприятие один раз (unique).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_ratings', function (Blueprint $table) {
            $table->increments('id');
            // int(11) signed — такой же тип, как у id в таблицах дампа, иначе FK не создастся
            $table->integer('attendee_id');
            $table->integer('event_id');
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->dateTime('rated_at')->useCurrent();

            $table->unique(['attendee_id', 'event_id']);
            $table->foreign('attendee_id')->references('id')->on('attendees');
            $table->foreign('event_id')->references('id')->on('events');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE event_ratings ADD CONSTRAINT chk_event_ratings_rating CHECK (rating BETWEEN 1 AND 5)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_ratings');
    }
};
