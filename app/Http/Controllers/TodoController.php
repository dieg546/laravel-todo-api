<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return[
            "message"=>"Estamos en el index del TODO"
        ];

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $data = $request->all();

        $todoObj = Todo::create([

            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'description' => $data['description']

        ]);

        return[
            "message"=>"Estamos en el STORE del TODO",
            "todoObj"=>$todoObj
        ];

    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //

        return[
            "message"=>"Estamos en el SHOW del TODO",
            "todo"=>$todo
        ];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        //

        return[
            "message"=>"Estamos en el UPDATE del TODO"
        ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        //

        return[
            "message"=>"Estamos en el DESTROY del TODO"
        ];

    }
}
