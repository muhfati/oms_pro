<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveConditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_conditions', function (Blueprint $table) {
            $table->bigIncrements('leave_condition_id');
            $table->uuid('uuid');
            $table->string('condition_name')->nullable();
            $table->decimal('leave_allowance', 10, 2)->nullable();
            $table->string('unit')->nullable();
            $table->integer('number_of_day');
            $table->unsignedBigInteger('leave_type_id');
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('leave_type_id')->references('leave_type_id')->on('leave_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_conditions');
    }
}
