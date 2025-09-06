<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeReply;
use App\Models\comment;
use App\Http\Requests\StorecommentRequest;
use App\Http\Requests\UpdatecommentRequest;

class CommentController extends Controller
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


    public function reply(storeReply $request){
        $client = $request->attributes->get("client");
        $comment = comment::query()->create([
            "userId" => $client->id,
            "comment" => $request->get("comment"),
            "objId" => $request->get("objId"),
            "type" => $request->get("type"),
            "zan" => 0
        ]);
        $this->ok($comment);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorecommentRequest $request)
    {
        //
        $client = $request->attributes->get("client");
        $comment = comment::query()->create([
            "userId" => $client->id,
            "comment" => $request->get("comment"),
            "objId" => $request->get("objId"),
            "type" => $request->get("type"),
            "zan" => 0
        ]);
        $this->ok($comment);
    }


    /**
     * 回复其他评论
     */

    /**
     * Display the specified resource.
     */
    public function show(comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatecommentRequest $request, comment $comment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(comment $comment)
    {
        //
    }
}
