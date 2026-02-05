<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
    $posts = Post::paginate(5);
    return response()->json(['estado' => 'Ok', 'datos' => $posts]);
}

public function show($id) {
    $post = Post::find($id);
    if(!$post) {
        return response()->json(['estado' => 'No ok', 'datos' => 'No existe']);
    } else {
        return response()->json(['estado' => 'Ok', 'datos' => $post]);
    }
    
}

public function edit(Request $request, $id) {
    $request->validate(['titulo'=>'required', 'contenido'=>'required', 'autor'=>'required']);
    $post = Post::find($id);
    if($post) {
        $post->update($request->all());
        return response()->json(['estado' => 'Ok', 'datos' => $post]);
    } else {
        return response()->json(['estado' => 'No ok', 'datos' => 'Error']);
    }
    
}

public function destroy($id) {
    $post = Post::find($id);
    if($post) {
        $post->delete();
        return response()->json(['estado' => 'Ok', 'datos' => 'Borrado']);
    } else {
        return response()->json(['estado' => 'No ok', 'datos' => 'Error']);
    }
    
}
}
