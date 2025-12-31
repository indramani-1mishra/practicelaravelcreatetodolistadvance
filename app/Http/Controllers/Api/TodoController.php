<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
  public function index()
{
    $responsedata = Todo::latest()->get();

    if ($responsedata->isEmpty()) {
        return response()->json([
            "message" => "Please add todo, there is no todo available",
            "data" => []
        ], 200);
    }

    return response()->json([
        "message" => "Todo found successfully",
        "data" => $responsedata,
    ], 200);
}

    public function store(Request $request){

        $request->validate([
            "title"=> "required",
        ]);
        $todo = Todo:: create([
            "title"=>$request->title,
            "is_completed"=>$request->is_completed,
        ]);

        return response()->json([
            "message"=>"todo created successfully",
            "data" =>$todo,

        ]);

    }
    public function update(Request $request, $id){
        $updatedtodo = Todo::findorfail($id);
        $updatedtodo->update($request->all());
        return response()->json($updatedtodo);
    }

    public function destroy($id){
        Todo ::destroy($id);
        return response()->json([
            "message"=>"todo deleted successfully"
        ]);
    }
    public function search(Request $request)
{
    $query = $request->query('q');

    if (!$query) {
        return response()->json([
            'message' => 'Search query is required'
        ], 400);
    }

    $todos = Todo::where('title', 'LIKE', "%{$query}%")
                ->orderBy('created_at', 'desc')
                ->get();

    return response()->json($todos);
}
 public function bulkStore(Request $request)
{
    $request->validate([
        '*.title' => 'required|string',
        '*.is_completed' => 'required|boolean',
    ]);

    foreach ($request->all() as $todo) {
        Todo::create([
            'title' => $todo['title'],
            'is_completed' => $todo['is_completed'],
        ]);
    }

    return response()->json([
        'message' => 'Todos added successfully'
    ], 201);
}



}
