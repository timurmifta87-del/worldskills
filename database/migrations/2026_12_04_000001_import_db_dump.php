<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Импорт предоставленного дампа database/db-dump.sql.
 * Если таблицы уже импортированы вручную (через phpMyAdmin / HeidiSQL),
 * миграция ничего не делает.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events')) {
            return;
        }

        DB::unprepared(file_get_contents(database_path('db-dump.sql')));
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (['session_registrations', 'registrations', 'sessions', 'rooms', 'channels',
                     'event_tickets', 'events', 'organizers', 'attendees'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();
    }
};
