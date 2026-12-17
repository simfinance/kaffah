<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddShippingToOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('expedition', 100)->nullable()->after('order_date');
            $table->decimal('shipping_cost', 15, 2)->default(0)->after('expedition');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['expedition', 'shipping_cost']);
        });
    }
}
