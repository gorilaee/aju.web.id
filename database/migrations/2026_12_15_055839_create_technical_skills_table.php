<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTechnicalSkillsTable extends Migration
{
    public function up()
    {
        Schema::create('technical_skills', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->text('skills_list');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('technical_skills');
    }
}
