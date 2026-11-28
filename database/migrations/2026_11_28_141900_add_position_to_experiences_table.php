<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('experiences', 'position')) {
            Schema::table('experiences', function (Blueprint $table) {
                $table->unsignedInteger('position')->default(0)->after('active');
                $table->index('position');
            });
        }

        $ids = DB::table('experiences')->orderByDesc('id')->pluck('id');

        foreach ($ids as $index => $id) {
            DB::table('experiences')->where('id', $id)->update([
                'position' => $index + 1,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropIndex(['position']);
            $table->dropColumn('position');
        });
    }
};
