<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pricing_plans', function (Blueprint $table) {
            if (! Schema::hasColumn('pricing_plans', 'name')) {
                $table->string('name')->after('id');
                $table->string('slug')->unique()->after('name');
                $table->string('badge')->nullable()->after('slug');
                $table->text('description')->nullable()->after('badge');
                $table->decimal('monthly_price', 10, 2)->nullable()->after('description');
                $table->decimal('yearly_price', 10, 2)->nullable()->after('monthly_price');
                $table->string('currency', 10)->default('EGP')->after('yearly_price');
                $table->json('features_list')->nullable()->after('currency');
                $table->string('cta_text')->nullable()->after('features_list');
                $table->string('cta_url')->nullable()->after('cta_text');
                $table->boolean('is_featured')->default(false)->after('cta_url');
                $table->boolean('is_active')->default(true)->after('is_featured');
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pricing_plans', function (Blueprint $table) {
            $columns = array_filter([
                'name', 'slug', 'badge', 'description', 'monthly_price', 'yearly_price',
                'currency', 'features_list', 'cta_text', 'cta_url',
                'is_featured', 'is_active', 'sort_order',
            ], fn (string $col) => Schema::hasColumn('pricing_plans', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
