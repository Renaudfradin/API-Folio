<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private array $pages = [
        'Présentation' => 'presentation',
        'Compétences & Parcours' => 'competences-parcours',
        'Travaillons ensemble !' => 'travaillons-ensemble',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('blocks') || Schema::hasColumn('blocks', 'slug')) {
            return;
        }

        Schema::table('blocks', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->boolean('active')->default(false)->after('content');
        });

        $used = [];

        foreach (DB::table('blocks')->orderBy('id')->get() as $block) {
            $slug = $this->pages[$block->title] ?? Str::slug((string) $block->title);

            if ($slug === '') {
                $slug = 'block-'.$block->id;
            }

            $base = $slug;
            $suffix = 2;

            while (isset($used[$slug])) {
                $slug = $base.'-'.$suffix;
                $suffix++;
            }

            $used[$slug] = true;

            DB::table('blocks')->where('id', $block->id)->update([
                'slug' => $slug,
                'active' => array_key_exists($block->title, $this->pages),
            ]);
        }

        Schema::table('blocks', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('blocks') || ! Schema::hasColumn('blocks', 'slug')) {
            return;
        }

        Schema::table('blocks', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'active']);
        });
    }
};
