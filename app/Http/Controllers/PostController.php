<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    //
    public function create()
    {
        return view('post.create');
    }
    //
    public function store(Request $request)
    {
        $post = Post::create([
            'title' => $request->input('title'),
            'body' => $request->input('body'),
        ]);
        // $request->session()->flash('message', '保存しました');
        // return back();
        return back()->with('message', '保存しました');
    }
}
