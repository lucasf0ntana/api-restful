<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostApiController extends Controller
{
    public function index()
    {
        return response()->json(Post::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'conteudo' => ['required', 'string'],
        ]);

        $post = Post::create($validated);

        return response()->json($post, 201);
    }

    public function show(Post $post)
    {
        return response()->json($post);
    }

    public function update(Request $request, Post $post)
    {
        $rules = $request->isMethod('patch')
            ? [
                'titulo' => ['sometimes', 'required', 'string', 'max:255'],
                'conteudo' => ['sometimes', 'required', 'string'],
            ]
            : [
                'titulo' => ['required', 'string', 'max:255'],
                'conteudo' => ['required', 'string'],
            ];

        $validated = $request->validate($rules);

        $post->update($validated);

        return response()->json($post);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->noContent();
    }
}
