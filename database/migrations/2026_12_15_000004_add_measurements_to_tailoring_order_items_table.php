<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMeasurementsToTailoringOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::table('tailoring_order_items', function (Blueprint $table) {
            $table->json('measurements')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('tailoring_order_items', function (Blueprint $table) {
            $table->dropColumn('measurements');
        });
    }
}
