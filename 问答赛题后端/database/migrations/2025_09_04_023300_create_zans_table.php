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
        Schema::create('zans', function (Blueprint $table) {
            $table->id();
            $table->string("userId")->comment("<UNK>id");
            $table->string('objId')->comment("赞的目标id");
            $table->string("type")->comment("点赞的类型 1是 帖子 2是评论");
            $table->integer('zan')->comment("这是点赞个数");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zans');
    }
};
