<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsedActivityItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('used_activity_items', function (Blueprint $table) {
            $table->bigIncrements('used_activity_item_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('item_id');
            $table->boolean('is_approved')->default(false)->after('item_id');
            $table->string('payment_receipt')->nullable();
            $table->unsignedBigInteger('upload_type_id')->nullable();
            $table->unsignedBigInteger('payment_type_id')->nullable();
            $table->decimal('item_cost', 10, 2)->nullable(); 
            $table->unsignedBigInteger('proj_stage_activity_id');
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
        Schema::dropIfExists('used_activity_items');
    }
}
