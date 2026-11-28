<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solutions', function (Blueprint $table) {
            if (! Schema::hasColumn('solutions', 'title')) {
                $table->string('title')->after('id');
                $table->string('slug')->unique()->after('title');
                $table->text('summary')->nullable()->after('slug');
                $table->longText('description')->nullable()->after('summary');
                $table->json('workflow_steps')->nullable()->after('description');
                $table->string('icon')->nullable()->after('workflow_steps');
                $table->string('image')->nullable()->after('icon');
                $table->boolean('is_active')->default(true)->after('image');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solutions', function (Blueprint $table) {
            $columns = array_filter([
                'title', 'slug', 'summary', 'description', 'workflow_steps',
                'icon', 'image', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('solutions', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
