<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMainActivityItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('main_activity_items', function (Blueprint $table) {
            $table->bigIncrements('main_activity_item_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('proj_stage_activity_id');
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('item_id')->references('item_id')->on('items');
            $table->foreign('proj_stage_activity_id')->references('proj_stage_activity_id')->on('project_stage_activities');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('main_activity_items');
    }
}
