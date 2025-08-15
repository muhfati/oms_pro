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
        Schema::table('advertisements', function (Blueprint $table) {
            $table->string('working_status')->nullable();
            $table->integer('minimum_experience')->nullable();
            $table->string('special_consideration')->nullable();
            $table->string('admin_hierarchy_id',10)->nullable();   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            $table->string('working_status')->nullable();
            $table->integer('minimum_experience')->nullable();
            $table->string('special_consideration')->nullable();
            $table->string('admin_hierarchy_id',10)->nullable();
        });
    }
};
