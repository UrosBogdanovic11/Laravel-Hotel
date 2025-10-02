<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            
            $table->bigIncrements('UserID'); 

            
            $table->string('Name');
            $table->string('Surname');
            $table->string('Email')->unique(); 
            $table->string('password');
            $table->string('role'); 
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};