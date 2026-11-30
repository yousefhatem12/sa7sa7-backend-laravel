<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<int, array{table: string, columns: array<int, string>, name: string}>
     */
    private const INDEXES = [
        ['table' => 'page_sections', 'columns' => ['page_id', 'is_active', 'sort_order'], 'name' => 'ps_page_active_order_idx'],
        ['table' => 'page_sections', 'columns' => ['section_key', 'is_active'], 'name' => 'ps_key_active_idx'],
        ['table' => 'modules', 'columns' => ['is_active', 'sort_order'], 'name' => 'modules_active_order_idx'],
        ['table' => 'features', 'columns' => ['module_id', 'is_active', 'sort_order'], 'name' => 'features_module_active_order_idx'],
        ['table' => 'solutions', 'columns' => ['is_active', 'sort_order'], 'name' => 'solutions_active_order_idx'],
        ['table' => 'sectors', 'columns' => ['is_active', 'sort_order'], 'name' => 'sectors_active_order_idx'],
        ['table' => 'tutorials', 'columns' => ['module_id', 'is_active', 'sort_order'], 'name' => 'tutorials_module_active_order_idx'],
        ['table' => 'pricing_plans', 'columns' => ['is_active', 'sort_order'], 'name' => 'pricing_plans_active_order_idx'],
        ['table' => 'comments', 'columns' => ['status', 'created_at'], 'name' => 'comments_status_created_idx'],
        ['table' => 'reviews', 'columns' => ['is_approved', 'created_at'], 'name' => 'reviews_approved_created_idx'],
    ];

    public function up(): void
    {
        foreach (self::INDEXES as $index) {
            if (! Schema::hasTable($index['table']) || Schema::hasIndex($index['table'], $index['name'])) {
                continue;
            }

            Schema::table($index['table'], function (Blueprint $table) use ($index): void {
                $table->index($index['columns'], $index['name']);
            });
        }
    }

    public function down(): void
    {
        foreach (self::INDEXES as $index) {
            if (Schema::hasTable($index['table']) && Schema::hasIndex($index['table'], $index['name'])) {
                Schema::table($index['table'], function (Blueprint $table) use ($index): void {
                    $table->dropIndex($index['name']);
                });
            }
        }
    }
};
