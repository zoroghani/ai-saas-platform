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
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('integration_id');
            $table->string('url');
            $table->string('secret')->nullable();
            $table->json('events');
            $table->string('status')->default('active'); // active, inactive
            $table->json('headers')->nullable();
            $table->timestamp('last_triggered')->nullable();
            $table->integer('success_count')->default(0);
            $table->integer('failure_count')->default(0);
            $table->timestamps();

            $table->foreign('integration_id')->references('id')->on('integrations')
                  ->onUpdate('cascade')->onDelete('cascade');

            $table->index(['integration_id']);
            $table->index(['status']);
            $table->index(['last_triggered']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhooks');
    }
};
