<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePGsTable extends Migration
{
    public function up()
    {
        Schema::create('pgs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->string('city');
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pgs');
    }
}
