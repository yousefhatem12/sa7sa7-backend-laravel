<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_messages', 'full_name')) {
                $table->string('full_name')->after('id');
                $table->string('email')->after('full_name');
                $table->string('phone')->nullable()->after('email');
                $table->string('company_name')->nullable()->after('phone');
                $table->string('sector_name')->nullable()->after('company_name');
                $table->string('request_type')->default('contact')->after('sector_name');
                $table->text('message')->after('request_type');
                $table->string('status')->default('new')->after('message');
                $table->text('admin_notes')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $columns = array_filter([
                'full_name', 'email', 'phone', 'company_name', 'sector_name',
                'request_type', 'message', 'status', 'admin_notes',
            ], fn (string $col) => Schema::hasColumn('contact_messages', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
