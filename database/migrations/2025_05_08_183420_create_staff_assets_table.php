<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_assets', function (Blueprint $table) {
            $table->bigIncrements('staff_asset_id');
            $table->uuid('uuid');
            $table->date('start_date')->default(DB::raw('CURRENT_DATE'));
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('user_id');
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
        Schema::dropIfExists('staff_assets');
    }
}
