<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutorials', function (Blueprint $table) {
            if (! Schema::hasColumn('tutorials', 'module_id')) {
                $table->foreignId('module_id')->nullable()->after('id')->constrained('modules')->nullOnDelete();
                $table->string('title')->after('module_id');
                $table->string('slug')->unique()->after('title');
                $table->string('type')->default('article')->after('slug');
                $table->text('summary')->nullable()->after('type');
                $table->longText('content')->nullable()->after('summary');
                $table->string('video_url')->nullable()->after('content');
                $table->string('thumbnail')->nullable()->after('video_url');
                $table->string('duration')->nullable()->after('thumbnail');
                $table->boolean('is_featured')->default(false)->after('duration');
                $table->boolean('is_active')->default(true)->after('is_featured');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tutorials', function (Blueprint $table) {
            if (Schema::hasColumn('tutorials', 'module_id')) {
                $table->dropConstrainedForeignId('module_id');
            }

            $columns = array_filter([
                'title', 'slug', 'type', 'summary', 'content', 'video_url',
                'thumbnail', 'duration', 'is_featured', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('tutorials', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
