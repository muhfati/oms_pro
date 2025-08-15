<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetLinkDevicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_link_devices', function (Blueprint $table) {
            $table->bigIncrements('asset_link_device_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('link_device');
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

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
        Schema::dropIfExists('asset_link_devices');
    }
}
