<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetConditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_conditions', function (Blueprint $table) {
            $table->bigIncrements('asset_condition_id');
            $table->uuid('uuid');
            $table->date('start_date')->default(DB::raw('CURRENT_DATE'));
            $table->unsignedBigInteger('condition_id');
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('condition_id')->references('condition_id')->on('conditions');
            $table->foreign('asset_registration_id')->references('asset_registration_id')->on('asset_registrations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('asset_conditions');
    }
}
