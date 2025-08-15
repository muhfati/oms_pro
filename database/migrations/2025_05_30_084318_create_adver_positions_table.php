<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdverPositionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adver_positions', function (Blueprint $table) {
             $table->bigIncrements('advert_position_id');
            $table->uuid('uuid');
            $table->string('position_name');
            $table->unsignedBigInteger('advertisement_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('advertisement_id')->references('advertisement_id')->on('advertisements');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('adver_positions');
    }
}
