<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddAdminRecapFieldsToApplicationsTable extends Migration
{
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->date('request_date')->nullable()->after('reference');
            $table->text('contact_description')->nullable()->after('service');
            $table->boolean('update_expiry')->default(false)->after('document_path');
        });

        DB::table('applications')->where('status', 'Menunggu')->update(['status' => 'Menunggu kelengkapan dokumen dari Desa']);
        DB::table('applications')->where('status', 'Diproses')->update(['status' => 'Pemrosesan verifikasi Dokumen']);
        DB::table('applications')->where('status', 'Disetujui')->update(['status' => 'Selesai']);
    }

    public function down()
    {
        DB::table('applications')->where('status', 'Menunggu kelengkapan dokumen dari Desa')->update(['status' => 'Menunggu']);
        DB::table('applications')->where('status', 'Pemrosesan verifikasi Dokumen')->update(['status' => 'Diproses']);
        DB::table('applications')->where('status', 'Selesai')->update(['status' => 'Disetujui']);

        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['request_date', 'contact_description', 'update_expiry']);
        });
    }
}
