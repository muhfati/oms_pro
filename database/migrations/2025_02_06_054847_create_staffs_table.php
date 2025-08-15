<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staffs', function (Blueprint $table) {
            $table->bigIncrements('staff_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('user_id');
            $table->string('payroll_no'); 
            $table->string('ssf_number')->nullable();
            $table->string('hsf_number')->nullable();
            $table->string('tin_number')->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('employment_status')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staffs');
    }
}
