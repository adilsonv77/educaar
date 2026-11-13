<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Modelo3D;
use App\Models\Question;
use Illuminate\Http\Request;

class MapaController extends Controller
{
    function index ($id){
        $modelos = Modelo3D::where('activity_id',$id)->get();
        $questions = Question::where('activity_id',$id)->get();
        return view('pages.activity.map',[
            'id' => $id,
            'modelos' => $modelos,
            'questions' => $questions
        ]);
    }

    function store (Request $request){

    }
}
