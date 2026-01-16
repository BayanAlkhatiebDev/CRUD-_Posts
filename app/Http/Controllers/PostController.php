<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Policies\PostPloicy;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view("posts.index" , compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("posts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string",
            "description" => "required|string",
            'images'      => 'array|min:1',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post = Auth()->user()->posts()->create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        if($request->hasFile("images"))
        {
            foreach($request->file("images") as $image)
            {
                $imageName = time() . "_" . uniqid() . "." . $image->getClientOriginalExtension();
                $image->storeAs('posts', $imageName, 'public');
                PostImage::create([
                    'post_id' => $post->id,
                    'image' => 'posts/' . $imageName,
                    ]);
            }
        }
        return redirect()->route("posts.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view("posts.show" , compact("post"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view("posts.edit" , compact("post"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            "title" => "required|string",
            "description" => "required|string",
            'images'      => 'nullable|array|min:1',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post->update([
        'title'       => $request->title,
        'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image)
            {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('posts', $imageName, 'public');
                PostImage::create([ 'post_id' => $post->id, 'image' => 'posts/' . $imageName, ]);
            }
        }

        return redirect()->route("posts.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route("posts.index");
    }
}
