<?php

namespace App\Http\Controllers;

use App\Models\Modelo3D;
use Illuminate\Http\Request;

class Modelo3DController extends Controller
{
    public function index($id){
        $modelos = Modelo3D::where('activity_id',$id)->get();

        return view('pages.activity.3dmodel',[
            'id' => $id,
            'modelos' => $modelos,
        ]);
    }

    public function store(Request $request)
    {
        $arquivo = $request->file('glb');

        $diretorio = public_path('modelos3d');

        $modelo = Modelo3D::create([
            'name' => $request->nome,
            'glb' => '',
            'activity_id' => $request->activity_id,
        ]);

        $novoNome = $modelo->id . '.glb';
        $arquivo->move($diretorio,$novoNome);

        $modelo->update([
            'glb' => $novoNome,
        ]);
    }
}
