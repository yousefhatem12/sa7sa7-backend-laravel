<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('features', function (Blueprint $table) {
            if (! Schema::hasColumn('features', 'module_id')) {
                $table->foreignId('module_id')->nullable()->after('id')->constrained('modules')->nullOnDelete();
                $table->string('title')->after('module_id');
                $table->string('slug')->unique()->after('title');
                $table->text('short_description')->nullable()->after('slug');
                $table->longText('description')->nullable()->after('short_description');
                $table->string('icon')->nullable()->after('description');
                $table->string('image')->nullable()->after('icon');
                $table->boolean('is_featured')->default(false)->after('image');
                $table->boolean('is_active')->default(true)->after('is_featured');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('features', function (Blueprint $table) {
            if (Schema::hasColumn('features', 'module_id')) {
                $table->dropConstrainedForeignId('module_id');
            }

            $columns = array_filter([
                'title', 'slug', 'short_description', 'description',
                'icon', 'image', 'is_featured', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('features', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
