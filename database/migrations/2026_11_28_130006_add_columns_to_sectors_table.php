<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sectors', function (Blueprint $table) {
            if (! Schema::hasColumn('sectors', 'name')) {
                $table->string('name')->after('id');
                $table->string('slug')->unique()->after('name');
                $table->text('short_description')->nullable()->after('slug');
                $table->longText('description')->nullable()->after('short_description');
                $table->json('highlights')->nullable()->after('description');
                $table->string('icon')->nullable()->after('highlights');
                $table->string('image')->nullable()->after('icon');
                $table->boolean('is_active')->default(true)->after('image');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sectors', function (Blueprint $table) {
            $columns = array_filter([
                'name', 'slug', 'short_description', 'description', 'highlights',
                'icon', 'image', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('sectors', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
