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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        $table->string('title', 120);
        $table->text('description')->nullable();
        $table->string('priority', 10)->default('medium');
        $table->string('status', 15)->default('todo');
        $table->date('due_date')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->timestamps();

        $table->index(['user_id', 'status']);
        $table->index(['user_id', 'due_date']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
