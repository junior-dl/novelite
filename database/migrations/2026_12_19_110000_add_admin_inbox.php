<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
ALTER TABLE novelite.users ADD COLUMN IF NOT EXISTS is_admin boolean NOT NULL DEFAULT false;
ALTER TABLE novelite.contact_messages ADD COLUMN IF NOT EXISTS handled_at timestamptz;
ALTER TABLE novelite.book_requests ADD COLUMN IF NOT EXISTS handled_at timestamptz;
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
ALTER TABLE novelite.users DROP COLUMN IF EXISTS is_admin;
ALTER TABLE novelite.contact_messages DROP COLUMN IF EXISTS handled_at;
ALTER TABLE novelite.book_requests DROP COLUMN IF EXISTS handled_at;
SQL);
    }
};
