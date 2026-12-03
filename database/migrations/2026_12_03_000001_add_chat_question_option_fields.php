<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('chat_questions')) {
            Schema::table('chat_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('chat_questions', 'image_path')) {
                    $table->string('image_path', 500)->nullable()->after('question');
                }

                if (!Schema::hasColumn('chat_questions', 'show_as_quick')) {
                    $table->boolean('show_as_quick')->default(true)->index()->after('sort_order');
                }
            });
        }

        if (Schema::hasTable('chat_quick_questions')) {
            Schema::table('chat_quick_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('chat_quick_questions', 'image_path')) {
                    $table->string('image_path', 500)->nullable()->after('question');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('chat_questions')) {
            Schema::table('chat_questions', function (Blueprint $table) {
                if (Schema::hasColumn('chat_questions', 'show_as_quick')) {
                    $table->dropIndex(['show_as_quick']);
                    $table->dropColumn('show_as_quick');
                }

                if (Schema::hasColumn('chat_questions', 'image_path')) {
                    $table->dropColumn('image_path');
                }
            });
        }

        if (Schema::hasTable('chat_quick_questions') && Schema::hasColumn('chat_quick_questions', 'image_path')) {
            Schema::table('chat_quick_questions', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }
    }
};
