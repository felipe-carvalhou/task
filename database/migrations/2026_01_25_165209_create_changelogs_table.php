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
    Schema::create('changelogs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
        $table->date('deploy_date');
        $table->foreignId('user_id')->constrained('users'); // Quem fez o deploy
        $table->string('version');
        $table->string('status'); // deploy pending, deployed, rollback
        $table->foreignId('backlog_id')->nullable()->constrained('backlogs')->cascadeOnDelete(); // Link com a task original
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changelogs');
    }
};
