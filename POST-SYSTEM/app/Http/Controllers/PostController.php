<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $posts = $user->isAdmin()
            ? Post::with('user')->latest()->get()
            : $user->posts()->latest()->get();

        return view($user->isAdmin() ? 'admin.dashboard' : 'author.dashboard', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255', 'content' => 'required|string']);

        auth()->user()->posts()->create($request->only('title', 'content'));

        return redirect()->route(auth()->user()->role . '.dashboard')->with('success', 'Post created!');
    }

    public function destroy(Post $post)
    {
        abort_unless(Auth::user()->isAdmin(), 403);
        $post->delete();
        return back()->with('success', 'Post deleted!');
    }
}
