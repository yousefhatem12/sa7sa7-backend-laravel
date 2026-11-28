<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            if (! Schema::hasColumn('modules', 'code')) {
                $table->string('code')->unique()->after('id');
                $table->string('name')->after('code');
                $table->string('slug')->unique()->after('name');
                $table->text('short_description')->nullable()->after('slug');
                $table->longText('description')->nullable()->after('short_description');
                $table->string('icon')->nullable()->after('description');
                $table->string('image')->nullable()->after('icon');
                $table->json('connected_modules')->nullable()->after('image');
                $table->boolean('is_featured')->default(false)->after('connected_modules');
                $table->boolean('is_active')->default(true)->after('is_featured');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $columns = array_filter([
                'code', 'name', 'slug', 'short_description', 'description',
                'icon', 'image', 'connected_modules', 'is_featured', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('modules', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
