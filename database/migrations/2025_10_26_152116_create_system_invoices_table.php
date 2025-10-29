<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('system_id');
            $table->unsignedBigInteger('invoice_number');
            $table->dateTime('invoice_date');
            $table->decimal('invoice_subtotal', 30, 2);
            $table->decimal('tax', 30, 2);
            $table->string('service');
            $table->string('user_name');
            $table->decimal('discount', 30, 2);
            $table->decimal('invoice_total', 30, 2);
            $table->decimal('refunded_amount', 30, 2);
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('system_invoices');
    }
}
