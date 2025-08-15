<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffStipendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_stipends', function (Blueprint $table) {
            $table->bigIncrements('staff_stipend_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('project_id');
            $table->string('app_comment')->nullable();
            $table->decimal('allowance_percent', 5, 2)->nullable(); 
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
        Schema::dropIfExists('staff_stipends');
    }
}
