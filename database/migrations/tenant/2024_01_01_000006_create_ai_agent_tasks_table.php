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
        Schema::create('ai_agent_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agent_id');
            $table->string('task_type'); // prompt, automation, analysis, etc.
            $table->json('input_data');
            $table->json('output_data')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->integer('priority')->default(5); // 1-10 scale
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('processing_time')->nullable(); // in seconds
            $table->unsignedBigInteger('requested_by');
            $table->timestamps();
            
            $table->foreign('agent_id')->references('id')->on('ai_agents')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('requested_by')->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('cascade');
                  
            $table->index(['agent_id', 'status']);
            $table->index(['requested_by']);
            $table->index(['priority', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_agent_tasks');
    }
};
