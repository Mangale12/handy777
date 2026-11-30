<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('chat_questions')) {
            return;
        }

        Schema::create('chat_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->boolean('auto_reply_enabled')->default(false)->index();
            $table->text('auto_reply_message')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chat_questions');
    }
};
