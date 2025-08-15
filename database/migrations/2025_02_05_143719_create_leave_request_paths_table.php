<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveRequestPathsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_request_paths', function (Blueprint $table) {
            $table->bigIncrements('leave_request_path_id');
            $table->uuid('uuid');
            $table->string('permision_name');           
            $table->integer('sequence');
            $table->unsignedBigInteger('leave_type_id');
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
        Schema::dropIfExists('leave_request_paths');
    }
}
