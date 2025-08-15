<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fund_sources', function (Blueprint $table) {
            $table->bigIncrements('fund_source_id');
            $table->uuid('uuid');
            $table->string('source_name'); 
            $table->string('source_email');
            $table->string('source_phone_number');
            $table->unsignedBigInteger('fund_source_type_id');
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('fund_source_type_id')->references('fund_source_type_id')->on('fund_source_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fund_sources');
    }
};
