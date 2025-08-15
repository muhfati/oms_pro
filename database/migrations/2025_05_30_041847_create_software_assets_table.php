<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoftwareAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('software_assets', function (Blueprint $table) {
            $table->bigIncrements('software_asset_id');
            $table->uuid('uuid');
            $table->string('folder_name');
            $table->string('access_type');
            $table->string('ownership_type');
            $table->string('soft_file_name')->nullable(); 
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('software_assets');
    }
}
