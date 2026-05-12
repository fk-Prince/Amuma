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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->foreignId('to_user_id')->constrained('users', 'user_id');
            $table->foreignId('from_user_id')->constrained('users', 'user_id');
            $table->foreignId('branch_id')->constrained('branches', 'branch_id');
            $table->string('message_type');
            $table->string('message');
            $table->boolean('has_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
