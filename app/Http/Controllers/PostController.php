<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index()
    {
        return Inertia::render('Posts/Index', [
            'posts' => fn() => Post::paginate(5),
            'users' => Inertia::scroll(fn() => User::cursorPaginate(8))
        ]);
    }


    /**
     * Create post page
     */
    public function create()
    {
        return Inertia::render('Posts/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '-' . $file->getClientOriginalName();

            $validated['image'] = $file->storeAs('posts', $name, 'public');
        }

        Post::create($validated);

        // return Inertia::render('Posts/Index', [
        //     'posts' => fn() => Post::latest()->paginate(5),
        //     'users' => fn() => User::all(),
        // ]);

        return to_route('posts.index');
    }

    public function show(Post $post)
    {
        return Inertia::render('Posts/Show', [
            'post' => $post,
            'comments' => fn() => Inertia::merge(
                $post->comments()->paginate(20)
            )->prepend('data')
        ]);
    }
}
