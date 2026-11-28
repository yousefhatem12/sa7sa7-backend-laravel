<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            if (! Schema::hasColumn('page_sections', 'page_id')) {
                $table->foreignId('page_id')->after('id')->constrained('pages')->cascadeOnDelete();
                $table->string('section_key')->nullable()->after('page_id');
                $table->string('title')->after('section_key');
                $table->string('subtitle')->nullable()->after('title');
                $table->longText('content')->nullable()->after('subtitle');
                $table->json('items')->nullable()->after('content');
                $table->string('image')->nullable()->after('items');
                $table->string('cta_text')->nullable()->after('image');
                $table->string('cta_url')->nullable()->after('cta_text');
                $table->boolean('is_active')->default(true)->after('cta_url');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            if (Schema::hasColumn('page_sections', 'page_id')) {
                $table->dropConstrainedForeignId('page_id');
            }

            $columns = array_filter([
                'section_key', 'title', 'subtitle', 'content', 'items',
                'image', 'cta_text', 'cta_url', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('page_sections', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
