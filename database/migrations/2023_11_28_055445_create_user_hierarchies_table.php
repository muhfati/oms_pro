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
        Schema::create('user_hierarchies', function (Blueprint $table) {
            $table->bigIncrements('user_hierarche_id');
            $table->uuid('uuid');
            $table->date('employment_date');
            $table->date('contract_end_date')->nullable();
            $table->string('title');
            $table->string('admin_hierarchy_id',10)->nullable();    
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->unsignedBigInteger('employment_type_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('fund_source_id')->nullable(); 
            $table->string('status');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('employment_type_id')->references('employment_type_id')->on('employment_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_hierarchies');
    }
};
