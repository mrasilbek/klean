<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{

    public function index()
    {

        $posts = Post::all();


        return view('posts.index')->with('posts', $posts);
    }



    public function create()
    {
        return view('posts.create');
    }


    public function store(Request $request)
    {
        if ($request->hasfile('photo')) {
            $name = $request->file('photo')->getClientOriginalName();
            $path = $request->file('photo')->storeAs('post-photos', $name);
        };




        $post = Post::create([
            'title' => $request->title,
            'short_content' => $request->short_content,
            'content' => $request,
            'photo' => $path ?? null
        ]);

        return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        return view('posts.show')->with('post', $post);
    }


    public function edit(Post $post)
    {
        return view('posts.edit')->with(['post' => $post]);
    }


    public function update(StorePostRequest $request, Post $post)
    {

        if ($request->hasfile('photo')) {
            if (isset($post->photo)) {
                Storage::delete($post->photo);
            }


            $name = $request->file('photo')->getClientOriginalName();
            $path = $request->file('photo')->storeAs('post-photos', $name);
        }

        $post = Post::create([
            'title' => $request->title,
            'short_content' => $request->short_content,
            'content' => $request,
            'photo' => $path ?? $post->photo,
        ]);

        return redirect()->back();
    }


    public function destroy(Post $post)
    {
        if(isset($post->photo)){
            Storage::delete($post->photo);
        }

        $post->delete();

        return redirect()->route('posts.index');
    }
}
