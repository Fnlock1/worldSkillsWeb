<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tiezi extends Model
{
    /** @use HasFactory<\Database\Factories\TieziFactory> */
    use HasFactory;
    public $guarded = ['id'];

    public function user(){
        return $this->hasone(User::class,"id","userId");
    }

    public function comment(){
        return $this->hasMany(comment::class,"objId","id")->where("type","1");
    }


}
