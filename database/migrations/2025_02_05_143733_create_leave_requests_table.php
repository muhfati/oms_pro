<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->bigIncrements('leave_request_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('leave_condition_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->date('proposal_start_date');
            $table->date('proposal_end_date');
            $table->integer('duration_in_day'); 
            $table->string('contact_on_leave');
            $table->string('leave_year');
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->unsignedBigInteger('leave_request_path_id')->nullable();
            $table->integer('sequence')->nullable();
            $table->string('permision_name')->nullable();
            $table->string('status');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('acting_staff')->nullable();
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
        Schema::dropIfExists('leave_requests');
    }
}
