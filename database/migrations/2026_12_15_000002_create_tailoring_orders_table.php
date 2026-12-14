<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTailoringOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('tailoring_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('order_code', 40)->unique();
            $table->unsignedBigInteger('customer_id');
            $table->date('order_date');
            $table->date('due_date')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('expedition', 60)->nullable();
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->string('status', 40)->default('Menunggu Antrean');
            $table->timestamps();

            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tailoring_orders');
    }
}
