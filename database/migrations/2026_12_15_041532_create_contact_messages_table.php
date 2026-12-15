<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('source')->default('kontak');
            $table->string('sender_name');
            $table->string('customer_number')->nullable();
            $table->string('phone')->default('-');
            $table->string('category');
            $table->text('message');
            $table->string('status')->default('Baru')->index();
            $table->string('assigned_unit')->default('Tim Reaksi Cepat Distribusi');
            $table->text('admin_notes')->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
