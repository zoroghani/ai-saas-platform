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
        Schema::create('team_invitations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->string('email');
            $table->string('role')->default('member');
            $table->unsignedBigInteger('invited_by');
            $table->string('token')->unique();
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // pending, accepted, declined, expired
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();

            $table->foreign('team_id')->references('id')->on('teams')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('invited_by')->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('cascade');

            $table->index(['team_id']);
            $table->index(['email']);
            $table->index(['status']);
            $table->index(['expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_invitations');
    }
};
