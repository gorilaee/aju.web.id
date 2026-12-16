<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEducationThesesTable extends Migration
{
    public function up()
    {
        Schema::create('education_theses', function (Blueprint $table) {
            $table->id();
            $table->string('institution');
            $table->string('degree');
            $table->string('graduation_date');
            $table->string('gpa');
            $table->text('thesis_title');
            $table->text('thesis_description');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('education_theses');
    }
}
