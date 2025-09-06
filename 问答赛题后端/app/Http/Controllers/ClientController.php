<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginReq;
use App\Models\client;
use App\Http\Requests\StoreclientRequest;
use App\Http\Requests\UpdateclientRequest;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{

    public function login(loginReq $request)
    {
        $client = client::query()->where([
            'email' => request('email'),
            'password' => request('password')
        ])->first();
        if (!$client){
            $this->not();
        }
        $token = Hash::make("token");
        $client->token = $token;
        $client->save();
        $this->ok($client->only(["token"]));
    }

    public function register(StoreclientRequest $request)
    {
        $token = Hash::make("token");
        $client = client::query()->create([
            'email' => request('email'),
            'password' => request('password'),
            "name" => request('nickname'),
           "token" => $token,
        ]);
        $this->ok($client->only(["token"]));
    }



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

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreclientRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateclientRequest $request, client $client)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(client $client)
    {
        //
    }
}
