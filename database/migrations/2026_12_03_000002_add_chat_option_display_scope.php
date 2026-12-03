<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        foreach (['chat_questions', 'chat_quick_questions'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'display_scope')) {
                    $table->string('display_scope', 10)->default('both')->index();
                }
            });
        }
    }

    public function down()
    {
        foreach (['chat_questions', 'chat_quick_questions'] as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'display_scope')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropIndex(['display_scope']);
                $table->dropColumn('display_scope');
            });
        }
    }
};
