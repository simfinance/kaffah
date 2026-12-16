<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTailoringMeasurementsTable extends Migration
{
    public function up()
    {
        Schema::create('tailoring_measurements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('customer_id');
            $table->string('measurement_type', 30);
            $table->string('size_label', 10)->nullable();
            $table->string('size_label_custom', 100)->nullable();
            $table->date('measured_at');
            $table->json('measurements')->nullable();
            $table->text('custom_measurements')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->index(['customer_id', 'measured_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tailoring_measurements');
    }
}
