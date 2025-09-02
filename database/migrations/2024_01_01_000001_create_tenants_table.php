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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->unique();
            $table->string('subdomain')->unique()->nullable();
            $table->string('domain')->nullable()->unique();
            $table->enum('status', ['active', 'inactive', 'suspended', 'trial'])
                  ->default('trial');
            $table->string('plan')->default('starter');
            $table->integer('max_users')->default(10);
            $table->integer('max_storage')->default(1024); // MB
            $table->integer('max_ai_agents')->default(5);
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('subscription_ends_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->text('suspension_reason')->nullable();
            $table->json('settings')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index(['plan']);
            $table->index(['trial_ends_at']);
            $table->index(['subscription_ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
