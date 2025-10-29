<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->string('name');
            $table->string('email');
            $table->string('tax_number')->nullable();
            $table->string('password');
            $table->string('contact')->nullable();
            $table->string('avatar');
            $table->boolean('is_active')->default(1);
            $table->unsignedBigInteger('created_by')->default(0);
            $table->dateTime('email_verified_at')->nullable();
            $table->string('billing_name')->nullable();
            $table->string('billing_country')->nullable();
            $table->string('billing_state')->nullable();
            $table->string('billing_city')->nullable();
            $table->string('billing_phone')->nullable();
            $table->string('billing_zip')->nullable();
            $table->string('billing_additional_information')->nullable();
            $table->string('billing_floor')->nullable();
            $table->string('billing_placework')->nullable();
            $table->string('billing_landmark')->nullable();
            $table->string('shipping_name')->nullable();
            $table->string('shipping_country')->nullable();
            $table->string('shipping_state')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->string('shipping_zip')->nullable();
            $table->string('shipping_additional_information')->nullable();
            $table->string('shipping_floor')->nullable();
            $table->string('shipping_placework')->nullable();
            $table->string('shipping_landmark')->nullable();
            $table->string('billing_address');
            $table->string('shipping_address');
            $table->char('client_type');
            $table->unsignedBigInteger('branch_id');
            $table->char('lang')->default('en');
            $table->decimal('balance', 30, 2)->default(0);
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
        Schema::dropIfExists('clients');
    }
}
