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
        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id('subscription_payment_id');
            $table->uuid('subscription_payment_uuid')->unique();
            $table->string('xendit_invoice_id');
            $table->string('payment_reference_id');
            $table->foreignId('subscription_id')->constrained('subscriptions', 'subscription_id');
            $table->foreignId('price_id')->constrained('prices', 'price_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
    }
};
