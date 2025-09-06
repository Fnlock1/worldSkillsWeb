<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //

    public function ok($data = [], $staus = 200)
    {
        response()->json([
            "status" => $staus,
            "message" => "success",
            "data" => $data
        ], $staus)->send();
        die();
    }

    public function not()
    {
        response()->json([
            "message" => 'not found',
            "data" => []
        ], 404)->send();

        die();
    }
}
