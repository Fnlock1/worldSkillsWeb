<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\TieziController;
use App\Http\Controllers\ZanController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('api/v1')->group(function () {
    // 用户
    Route::prefix('client')->group(function () {
        Route::post("/register",[ClientController::class,'r1.egister']);
        Route::post("/login",[ClientController::class,'login']);
    });

    // 发布帖子
    Route::prefix("tiezi")->group(function () {
        // 创建帖子
        Route::post("/",[TieziController::class,'store'])->middleware([\App\Http\Middleware\istoekn::class]);
        Route::get("/{id}",[TieziController::class,'isShow']);
        // 编辑帖子
        Route::post("/{id}",[TieziController::class,'update'])->middleware([\App\Http\Middleware\istoekn::class,\App\Http\Middleware\TieziIsme::class]);

        // 帖子列表
        Route::get("/",[TieziController::class,'index']);
    });


    //评论
    Route::prefix("comment")->group(function () {
        //发布评论
        Route::post("/" ,[\App\Http\Controllers\CommentController::class,'store'])->middleware([\App\Http\Middleware\istoekn::class,\App\Http\Middleware\istiezi::class]);
        //回复评论
        Route::post("/reply",[\App\Http\Controllers\CommentController::class,'reply'])->middleware([\App\Http\Middleware\istoekn::class,\App\Http\Middleware\iscomment::class]);
    });

    Route::prefix("/zan")->group(function () {
        //点赞 帖子/评论
        Route::post('/',[ZanController::class,'store'])->middleware([\App\Http\Middleware\istoekn::class,\App\Http\Middleware\istiezi::class]);
        Route::post('/comment/',[ZanController::class,'comment'])->middleware([\App\Http\Middleware\istoekn::class,\App\Http\Middleware\iscomment::class]);
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
