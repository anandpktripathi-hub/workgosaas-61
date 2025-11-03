<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'invoice_payments', function (Blueprint $table){
            $table->bigIncrements('id');
            $table->unsignedBigInteger('transaction_id');
            $table->integer('client_id')->default(0);
            $table->unsignedBigInteger('invoice_id');
            $table->float('amount', 25, 2);
            $table->date('date');
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->string('payment_type', 100)->nullable();
            $table->text('notes')->nullable();
            $table->string('receipt')->nullable();
            $table->timestamps();
        }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoice_payments');
    }
}
