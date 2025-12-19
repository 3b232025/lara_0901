<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\PostRequest;

class AdminPostsController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'DESC')->get();
        $data = ['posts' => $posts];
        return view('admin.posts.index', $data);
    }

    public function create()
    {
        return view('admin.posts.create');
    }

   public function store(PostRequest $request)
{
    Post::create($request->all());
    return redirect()->route('admin.posts.index');
}

    public function edit(Post $post)
    {
    $data = ['post' => $post,];
    return view('admin.posts.edit', $data);
    }

    public function update(PostRequest $request, $id)
{
    $post = Post::find($id);
    $post->update($request->all());

    return redirect()->route('admin.posts.index');
}

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index');
    }
}
