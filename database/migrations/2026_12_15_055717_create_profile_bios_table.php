<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfileBiosTable extends Migration
{
    public function up()
    {
        Schema::create('profile_bios', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('birth_info');
            $table->text('address');
            $table->string('phone');
            $table->string('email');
            $table->text('summary')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('profile_bios');
    }
}
