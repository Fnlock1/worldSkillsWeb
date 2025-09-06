<?php

namespace App\Http\Controllers;

use App\Http\Requests\commentZan;
use App\Models\zan;
use App\Http\Requests\StorezanRequest;
use App\Http\Requests\UpdatezanRequest;

class ZanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    public function comment(commentZan $request)
    {
        // 获取帖子
        $comment = $request->attributes->get('comment');
        $clientId = $request->attributes->get('client');

        // 目标创建帖子点赞数据记录
        $zan = zan::query()->create([
            "userId" => $clientId->id,
            "objId" => $comment->id,
            "type" => $request->get('type'),
            "zan" => $request->get('zan')
        ]);
        // 创建完之后 要给对应的帖子/加一或者减1
        $comment->zan =+ $zan->zan;
        $comment->save();
        $this->ok($zan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorezanRequest $request)
    {
        // 获取帖子
         $tiezi= $request->attributes->get('tiezi');
         $clientId = $request->attributes->get('client');

         // 目标创建帖子点赞数据记录
        $zan = zan::query()->create([
            "userId" => $clientId->id,
            "objId" => $tiezi->id,
            "type" => $request->get('type'),
            "zan" => $request->get('zan')
        ]);
        // 创建完之后 要给对应的帖子/加一或者减1
        $tiezi->zan =+ $zan->zan;
        $tiezi->save();
        $this->ok($zan);
    }

    /**
     * Display the specified resource.
     */
    public function show(zan $zan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(zan $zan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatezanRequest $request, zan $zan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(zan $zan)
    {
        //
    }
}
