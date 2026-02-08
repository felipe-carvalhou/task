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
    Schema::create('backlogs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
        $table->string('task_name');
        $table->text('description')->nullable();
        $table->string('type'); // feature, bugfix, new screen
        $table->string('status')->default('pending'); // pending, in progress, done
        $table->foreignId('assigned_to')->nullable()->constrained('users'); // Quem cuida da task
        $table->integer('priority')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backlogs');
    }
};
