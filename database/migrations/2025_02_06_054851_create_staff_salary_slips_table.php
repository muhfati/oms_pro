<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffSalarySlipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_salary_slips', function (Blueprint $table) {
            $table->bigIncrements('staff_salary_slip_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('salary_slip_id');
            $table->unsignedBigInteger('staff_id');
            $table->string('admin_hierarchy_id',10)->nullable();    
            $table->string('status');       
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('salary_slip_id')->references('salary_slip_id')->on('salary_slips');
            $table->foreign('staff_id')->references('staff_id')->on('staffs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staff_salary_slips');
    }
}
