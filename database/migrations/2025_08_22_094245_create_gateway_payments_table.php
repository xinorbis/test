<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGatewayPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gateway_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('payment_id')->nullable(false);
            $table->string('status')->nullable(false);
            $table->unsignedInteger('amount')->default(0);
            $table->unsignedInteger('amount_paid')->default(0);
            $table->timestamp('status_updated_at')->nullable(false);
            $table->enum('gateway', ['gatewayOne', 'gatewayTwo'])->nullable(false);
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
        Schema::dropIfExists('gateway_payments');
    }
}
