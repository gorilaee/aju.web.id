<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSortOrderToEducationThesesTable extends Migration
{
    public function up()
    {
        Schema::table('education_theses', function (Blueprint $table) {
            $table->integer('sort_order')->default(1)->after('thesis_description');
        });
    }

    public function down()
    {
        Schema::table('education_theses', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
}
