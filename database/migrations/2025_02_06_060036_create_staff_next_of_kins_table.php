<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffNextOfKinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_next_of_kins', function (Blueprint $table) {
            $table->bigIncrements('staff_next_of_kin_id');
            $table->uuid('uuid');
            $table->string('first_name');
            $table->string('middle_name');
            $table->string('last_name');
            $table->string('address');
            $table->string('gender');
            $table->string('phone_number');
            $table->unsignedBigInteger('relation_id');
            $table->string('house_no');
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->rememberToken();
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
        Schema::dropIfExists('staff_next_of_kin');
    }
}
