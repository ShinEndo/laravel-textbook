<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    //
    public function index()
    {
        $posts = Post::with('user')->get();
        // $posts = Post::where('user_id', auth()->id())->get();
        return view('post.index', compact('posts'));
    }
    //
    public function show($id)
    {
        $post = Post::find($id);
        return view('post.show', compact('post'));
    }
    //
    public function create()
    {
        return view('post.create');
    }
    //
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required|max:400',
        ]);
        $validated['user_id'] = auth()->id();
        $post = Post::create($validated);
        
        // $request->session()->flash('message', '保存しました');
        // return back();
        return back()->with('message', '保存しました');
    }
}
