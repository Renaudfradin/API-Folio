<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        if (! Schema::hasTable('blocks') || ! Schema::hasColumn('blocks', 'content')) {
            return;
        }

        if (Schema::getColumnType('blocks', 'content') !== 'jsonb') {
            return;
        }

        DB::statement('ALTER TABLE blocks ALTER COLUMN content TYPE json USING content::json');
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        if (! Schema::hasTable('blocks') || ! Schema::hasColumn('blocks', 'content')) {
            return;
        }

        if (Schema::getColumnType('blocks', 'content') === 'jsonb') {
            return;
        }

        DB::statement('ALTER TABLE blocks ALTER COLUMN content TYPE jsonb USING content::jsonb');
    }
};
