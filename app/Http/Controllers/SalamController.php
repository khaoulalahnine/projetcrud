<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalamController extends Controller
{
    public function salam(){
 return response()->json([
                "message" => "salam",
                
    ]);
    }

}
