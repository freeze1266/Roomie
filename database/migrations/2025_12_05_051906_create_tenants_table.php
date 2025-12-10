<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('tenants', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('room_id');   // foreign key to room
        $table->string('name');
        $table->string('phone');
        $table->string('email')->nullable();
        $table->string('id_proof')->nullable();   // Aadhar, Driving License etc
        $table->date('join_date');
        $table->timestamps();

        $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
    });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('tenants');
    }
};
