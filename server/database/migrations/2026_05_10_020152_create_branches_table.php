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
        Schema::create('branches', function (Blueprint $table) {
            $table->id('branch_id');
            $table->uuid('branch_uuid')->unique();
            $table->foreignId('owner_user_id')->constrained('users', 'user_id');
            $table->foreignId('organization_id')->nullable(true)->constrained('organizations', 'organization_id');
            $table->string('branch_name');
            $table->binary('primary_image')->nullable(true);
            $table->string('branch_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
