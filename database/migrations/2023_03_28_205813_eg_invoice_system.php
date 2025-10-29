<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EgInvoiceSystem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('eg_invoice_system', function (Blueprint $table) {
            $table->id();
            $table->decimal('netAmount', 10, 2);
            $table->decimal('totalAmount', 10, 2);
            $table->json('invoice_body');
            $table->unsignedBigInteger('branch_id');
            $table->boolean('status')->default(false);
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('branch_id')->references('id')->on('branches');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('eg_invoice_system');
    }
}
