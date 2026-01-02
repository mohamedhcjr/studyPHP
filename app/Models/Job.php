<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job 
{
    //

    public static function all(){
        return[
            [ "title"=>"software","salary"=>5],
            [ "title"=>"software AI","salary"=>55],
            [ "title"=>"software ML","salary"=>25],
            [ "title"=>"software Data","salary"=>15],
        ];
    }

}
