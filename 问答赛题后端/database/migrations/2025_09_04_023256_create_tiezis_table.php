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
        Schema::create('tiezis', function (Blueprint $table) {
            $table->id();
            $table->string("userId")->comment("这是发布用户id");
            $table->string('question')->comment("");
            $table->string('title')->comment("");
            $table->integer("zan")->comment("<UNK>")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiezis');
    }
};
