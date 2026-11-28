<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (! Schema::hasColumn('pages', 'title')) {
                $table->string('title')->after('id');
                $table->string('slug')->unique()->after('title');
                $table->string('subtitle')->nullable()->after('slug');
                $table->string('meta_title')->nullable()->after('subtitle');
                $table->text('meta_description')->nullable()->after('meta_title');
                $table->string('hero_title')->nullable()->after('meta_description');
                $table->text('hero_subtitle')->nullable()->after('hero_title');
                $table->string('hero_image')->nullable()->after('hero_subtitle');
                $table->string('cta_text')->nullable()->after('hero_image');
                $table->string('cta_url')->nullable()->after('cta_text');
                $table->boolean('is_active')->default(true)->after('cta_url');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $columns = array_filter([
                'title', 'slug', 'subtitle', 'meta_title', 'meta_description',
                'hero_title', 'hero_subtitle', 'hero_image', 'cta_text', 'cta_url',
                'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('pages', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
