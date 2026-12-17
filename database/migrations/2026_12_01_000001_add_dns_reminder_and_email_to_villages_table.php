<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDnsReminderAndEmailToVillagesTable extends Migration
{
    public function up()
    {
        Schema::table('villages', function (Blueprint $table) {
            $table->string('email', 150)->nullable()->after('dns');
            $table->timestamp('dns_reminder_sent_at')->nullable()->after('dns_expires_at');
            $table->date('dns_reminder_for_expires_at')->nullable()->after('dns_reminder_sent_at');
        });
    }

    public function down()
    {
        Schema::table('villages', function (Blueprint $table) {
            $table->dropColumn(['email', 'dns_reminder_sent_at', 'dns_reminder_for_expires_at']);
        });
    }
}
