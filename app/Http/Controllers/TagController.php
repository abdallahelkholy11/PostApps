<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TagController extends Controller
{

    
    public function index()
    {
        $tags = Tag::all();
        $posts = Post::all();
        return view('tag.index', compact('tags','posts'));
    }

    public function create()
    {
        return view('tag.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:20',
        ]);

        Tag::create([
            'name' => $request->name,
        ]);

        return back()->with('success', 'Tag added successfully');
    }

   

   

    public function edit( $id)
    {
        $tag = Tag::findOrFail($id);
        return view('tag.edit', compact('tag'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|string|max:20',
        ]);

        $tag = tag::findOrFail($id);

        $tag->update([
            'name' => $request->name,
            
        ]);

        return redirect()->route('tags.index')
            ->with('update_success', 'Tag updated successfully');
    }

    public function destroy(int $id)
    {
        Tag::findOrFail($id)->delete();

        return redirect()->route('tags.index')
            ->with('delete_success', 'Tag deleted successfully');
    }
}