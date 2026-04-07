<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('merchant_id')->nullable(false);
            $table->unsignedInteger('payment_id')->nullable(false);
            $table->foreignId('user_id')->nullable(false);
            $table->string('status')->nullable(false);
            $table->unsignedInteger('amount')->default(0);
            $table->unsignedInteger('amount_paid')->default(0);
            $table->enum('gateway', ['gatewayOne', 'gatewayTwo'])->nullable(false);
            $table->timestamp('status_updated_at')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
