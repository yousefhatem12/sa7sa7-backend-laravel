<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'key')) {
                $table->string('key')->unique()->after('id');
                $table->string('group')->default('general')->index()->after('key');
                $table->string('label')->after('group');
                $table->string('type')->default('text')->after('label');
                $table->longText('value')->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = array_filter([
                'key', 'group', 'label', 'type', 'value',
            ], fn (string $col) => Schema::hasColumn('settings', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
