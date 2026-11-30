<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('chat_emails')) {
            return;
        }

        Schema::table('chat_emails', function (Blueprint $table) {
            if (!Schema::hasColumn('chat_emails', 'phone')) {
                $table->string('phone', 50)->nullable()->after('display_name');
            }
            if (!Schema::hasColumn('chat_emails', 'game_id')) {
                $table->string('game_id', 100)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('chat_emails', 'facebook_name')) {
                $table->string('facebook_name', 100)->nullable()->after('game_id');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('chat_emails')) {
            return;
        }

        Schema::table('chat_emails', function (Blueprint $table) {
            foreach (['facebook_name', 'game_id', 'phone'] as $column) {
                if (Schema::hasColumn('chat_emails', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
