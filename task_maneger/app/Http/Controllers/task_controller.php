<?php

namespace App\Http\Controllers;

use App\Models\tasks;
use Illuminate\Http\Request;

class task_controller extends Controller
{
    public function index () {
        $task = tasks::all();
        return view('index',['task'=>$task]);
    }

    public function store(Request $req){
        $new = tasks::create([
            'title'=>$req->title,
            'description'=>$req->description,
            'status'=>$req->status
        ]);
        return redirect()->back();
    }

    public function destroy($id){
       $id_task= tasks::findOrFail($id);
       $id_task->delete();
         return redirect()->back();
    }

}
