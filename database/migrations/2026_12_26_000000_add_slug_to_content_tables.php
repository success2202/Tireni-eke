<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Table => [column the slug is made from, fallback when that is empty].
     */
    private array $tables = [
        'services' => ['title', 'service'],
        'abouts' => ['title', 'about'],
        'blogs' => ['title', 'blog'],
        'sliders' => ['title', 'slider'],
        'testimonials' => ['name', 'testimonial'],
        'privacy_policies' => [null, 'privacy-policy'],
        'terms_conditions' => [null, 'terms-condition'],
    ];

    public function up(): void
    {
        foreach ($this->tables as $table => [$source, $fallback]) {
            if (! Schema::hasTable($table) || Schema::hasColumn($table, 'slug')) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) {
                $t->string('slug', 191)->nullable()->after('id');
            });

            $used = [];
            foreach (DB::table($table)->orderBy('id')->get() as $row) {
                $base = $source ? Str::slug(Str::limit((string) $row->{$source}, 150, '')) : '';
                $base = $base ?: $fallback;

                $slug = $base;
                for ($i = 2; isset($used[$slug]); $i++) {
                    $slug = $base.'-'.$i;
                }
                $used[$slug] = true;

                DB::table($table)->where('id', $row->id)->update(['slug' => $slug]);
            }

            Schema::table($table, function (Blueprint $t) {
                $t->unique('slug');
            });
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->tables) as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'slug')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropUnique(['slug']);
                    $t->dropColumn('slug');
                });
            }
        }
    }
};
