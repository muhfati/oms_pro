<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoftwareAssetAccessRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('software_asset_access_roles', function (Blueprint $table) {
            $table->bigIncrements('soft_asset_access_role_id');
            $table->uuid('uuid');
            $table->string('access_role');
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('software_asset_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('asset_registration_id')->references('asset_registration_id')->on('asset_registrations');
            $table->foreign('software_asset_id')->references('software_asset_id')->on('software_assets');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('software_asset_access_roles');
    }
}
