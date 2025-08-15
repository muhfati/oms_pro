<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetSpecificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_specifications', function (Blueprint $table) {
            $table->bigIncrements('asset_specification_id');
            $table->uuid('uuid');
            $table->string('ram_capacity');
            $table->string('disk_capacity');
            $table->string('cpu_capacity');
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
        Schema::dropIfExists('asset_specifications');
    }
}
