<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('chat_quick_questions')) {
            return;
        }

        Schema::table('chat_quick_questions', function (Blueprint $table) {
            if (!Schema::hasColumn('chat_quick_questions', 'auto_reply_enabled')) {
                $table->boolean('auto_reply_enabled')->default(false)->index();
            }

            if (!Schema::hasColumn('chat_quick_questions', 'auto_reply_message')) {
                $table->text('auto_reply_message')->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('chat_quick_questions')) {
            return;
        }

        Schema::table('chat_quick_questions', function (Blueprint $table) {
            if (Schema::hasColumn('chat_quick_questions', 'auto_reply_enabled')) {
                $table->dropIndex(['auto_reply_enabled']);
                $table->dropColumn('auto_reply_enabled');
            }

            if (Schema::hasColumn('chat_quick_questions', 'auto_reply_message')) {
                $table->dropColumn('auto_reply_message');
            }
        });
    }
};
