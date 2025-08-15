<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffDeductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_deductions', function (Blueprint $table) {
            $table->bigIncrements('staff_deduction_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('staff_id');
            $table->string('app_comment')->nullable(); 
            $table->unsignedBigInteger('tax_deduction_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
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
        Schema::dropIfExists('staff_deductions');
    }
}
