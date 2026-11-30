<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 50);
            $table->text('message')->nullable();
            $table->string('email')->nullable();
            $table->string('business_name')->nullable();
            $table->string('inquiry_type')->nullable();
            $table->string('subject')->nullable();
            $table->text('formatted_whatsapp_message')->nullable();
            $table->text('whatsapp_url')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
