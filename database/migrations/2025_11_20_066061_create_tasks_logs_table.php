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
        Schema::create('tasks_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id')->nullable()->constrained('users')->onDelete('set null'); // who did action
            $table->foreignId('tasks_id')->constrained('tasks')->onDelete('cascade');
            $table->string('action'); // e.g., created, updated, status_changed
            $table->longText('changed_from')->nullable(); 
            $table->longText('changed_to')->nullable();
            $table->json('changed_from_json')->nullable();
            $table->json('changed_to_json')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks_logs');
    }
};
