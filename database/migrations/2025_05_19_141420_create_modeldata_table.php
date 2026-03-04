<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('modeldata', function (Blueprint $table) {
            $table->id('id');
            $table->integer('id_users');
            $table->string('nama');
            $table->string('email');
            $table->string('no_hp');
            $table->string('username');
            $table->string('password');
            $table->enum('level',['petugas','admin','user'])->default('user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('modeldata');
    }
};
