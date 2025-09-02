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
        Schema::create('ai_agents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['chatbot', 'automation', 'analytics', 'workflow', 'custom']);
            $table->enum('status', ['active', 'inactive', 'training', 'error'])->default('inactive');
            $table->json('configuration');
            $table->json('capabilities');
            $table->json('integration_settings')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->decimal('success_rate', 5, 2)->default(0);
            $table->integer('total_tasks')->default(0);
            $table->integer('successful_tasks')->default(0);
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();
            
            $table->foreign('created_by')->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('set null');
                  
            $table->index(['type', 'status']);
            $table->index(['created_by']);
            $table->index(['last_activity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_agents');
    }
};
