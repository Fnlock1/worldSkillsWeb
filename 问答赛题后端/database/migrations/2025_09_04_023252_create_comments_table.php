<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('userId')->comment("这是用户id");
            $table->string("objId")->comment("这是目标id");
            $table->string("type")->comment("<UNK> 1 是帖子<UNK> <UNK> 2 是 用户的评论<UNK>");
            $table->string('comment')->comment("这是评论内容");
            $table->integer('zan')->comment("<UNK>");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
