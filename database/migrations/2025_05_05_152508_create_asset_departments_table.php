<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_departments', function (Blueprint $table) {
            $table->bigIncrements('asset_department_id');
            $table->uuid('uuid');
            $table->date('start_date')->default(DB::raw('CURRENT_DATE'));
            $table->unsignedBigInteger('asset_registration_id');
            $table->string('admin_hierarchy_id',10);
            $table->string('receive_comment');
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
        Schema::dropIfExists('asset_departments');
    }
}
