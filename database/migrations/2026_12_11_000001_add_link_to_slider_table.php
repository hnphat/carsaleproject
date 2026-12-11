<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddLinkToSliderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('slider', function (Blueprint $table) {
            $table->string('link')->nullable()->after('baiViet');
        });

        DB::statement('ALTER TABLE slider MODIFY baiViet INT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE slider MODIFY baiViet INT NOT NULL');

        Schema::table('slider', function (Blueprint $table) {
            $table->dropColumn('link');
        });
    }
}
