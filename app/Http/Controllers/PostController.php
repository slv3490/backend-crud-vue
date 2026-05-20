<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index() 
    {
        $posts = Post::select("id", "title", "body", "user_id")->get();

        return PostResource::collection($posts)->additional([
            "status" => true,
            "message" => "Posts obtenidos correctamente."
        ])->response()->setStatusCode(200);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data["user_id"] = Auth::id();
        
        $post = Post::create($data);

        return (new PostResource($post))->additional([
            "status" => true,
            "message" => "Post creado correctamente."
        ])->response()->setStatusCode(201);
    }

    public function update(PostRequest $request, Post $post) 
    {
        $this->authorize("update", $post);
        
        $post->update($request->validated());

        return (new PostResource($post))->additional([
            "status" => true,
            "message" => "Post actualizado correctamente."
        ])->response()->setStatusCode(201);
    }

    public function destroy(Post $post)
    {
        $this->authorize("delete", $post);
    
        $post->delete();

        return response()->noContent(204);
    }
}