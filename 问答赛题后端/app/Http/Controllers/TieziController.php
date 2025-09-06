<?php

namespace App\Http\Controllers;

use App\Models\tiezi;
use App\Http\Requests\StoretieziRequest;
use App\Http\Requests\UpdatetieziRequest;

class TieziController extends Controller
{
    public function isShow(\Illuminate\Http\Client\Request $request, $id)
    {
        $tiezi = tiezi::query()->where([
            "id" => $id
        ])->with([
            'user', 'comment', "comment.user"
        ])->first();

        $this->ok($tiezi);
    }




    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $collection = tiezi::query()->with([
            'user', 'comment', "comment.user"
        ])->get();
        return $this->ok($collection);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoretieziRequest $request)
    {
        // 创建帖子
        $client = $request->attributes->get('client');
        $tiezi = tiezi::query()->create([
            "userId" => $client->id,
            "question" => $request->get('question'),
            "title" => $request->get('title'),
            "zan" => 0
        ]);

        $this->ok($tiezi);
    }

    /**
     * Display the specified resource.
     */
    public function show(tiezi $tiezi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tiezi $tiezi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetieziRequest $request)
    {
        $tiezi = $request->attributes->get('tiezi');
        $question = $request->get('question');
        $tiezi->question = $question;
        $tiezi->save();
        $this->ok($tiezi);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tiezi $tiezi)
    {
        //
    }
}
