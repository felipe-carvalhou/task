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
        // ATENÇÃO: Aqui deve ser 'reminders', não 'changelogs'
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            // Vincula ao projeto
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            
            // Vincula ao usuário que vai receber o aviso (Stakeholder)
            $table->foreignId('stakeholder_user_id')->constrained('users')->cascadeOnDelete();
            
            // Data do aviso
            $table->dateTime('notification_date');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};