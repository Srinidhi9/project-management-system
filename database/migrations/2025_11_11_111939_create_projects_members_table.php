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
        Schema::create('projects_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('projects_id');
            $table->unsignedBigInteger('users_id');
            $table->unsignedBigInteger('projects_roles_id');
            $table->unsignedBigInteger('added_by');

            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('projects_id')
              ->references('id')->on('projects')
              ->onDelete('cascade');
            $table->foreign('users_id')
              ->references('id')->on('users')
              ->onDelete('cascade');
            $table->foreign('projects_roles_id')
              ->references('id')->on('projects_roles')
              ->onDelete('cascade');
            $table->foreign('added_by')
              ->references('id')->on('users')
              ->onDelete('cascade');
            $table->unique(['projects_id','users_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects_members');
    }
};
