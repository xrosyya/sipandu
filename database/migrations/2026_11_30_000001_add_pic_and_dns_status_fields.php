<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPicAndDnsStatusFields extends Migration
{
    public function up()
    {
        Schema::table('villages', function (Blueprint $table) {
            $table->string('dns_status', 20)->nullable()->after('dns');
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->string('pic_name', 150)->nullable()->after('service');
            $table->string('pic_phone', 20)->nullable()->after('pic_name');
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['pic_name', 'pic_phone']);
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->dropColumn('dns_status');
        });
    }
}
