<?php

namespace App\Http\Controllers;


use App\Exports\PostsExport;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Fruitcake\LaravelDebugbar\Facades\Debugbar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class PostController extends Controller
{





   
    public function index()
    {
        $posts = Post::orderByDesc('id')->paginate(10);
        
        Debugbar::addMessage('index viewd sucssefully');
        return view('posts.index', compact('posts'));
    }


public function export()
    {
    return Excel::download(new PostsExport, 'posts.xlsx');
    }





    public function showone(int $id)
    {
        $post = Post::findOrFail($id);
        return view('posts.showone', compact('post'));
    }
public function show()
{
    $posts = Post::with('user')->orderByDesc('id')->paginate(10);

    return view('welcome', compact('posts'));
}
    public function create()
    {
        $users = User::all();
        $tags = Tag::all();
        return view('Posts.create',compact('users','tags'));
    }


    public function store(Request $request)
    {
        // Validation

        $request->validate([
            'title' => 'required|string|max:255',
            'Description' => 'required|string',
            'image' => 'nullable|image',
            'user_id' => 'required|exists:users,id',        ]);


$imagePath = 'posts/default.png'; // الصورة الافتراضية
if ($request->hasFile('image'))
 {    $imagePath = $request->file('image')->store('posts', 'public');
}
    
             
        $mypost = Post::create([
    'title' => $request->title,
    'Description' => $request->Description,
    'image' => $imagePath,
    'user_id' => $request->user_id,
]);

$mypost->tags()->sync($request->tags);

            return back()->with('success', 'Post added successfully');
    }

    public function edit(int $id)
    {
       $users = User::all();
        $post = Post::findOrFail($id);
        $tags = Tag::all();

return view('posts.edit', compact('post', 'users', 'tags'));
    }

  public function update(Request $request, int $id)
{
    // Validation
    $request->validate([
        'title' => 'required|string|max:255',
        'Description' => 'required|string',
        'image' => 'nullable|image',
        'user_id' => 'required|exists:users,id',
        'tags' => 'nullable|array',
        'tags.*' => 'exists:tags,id',
    ]);

    $post = Post::findOrFail($id);

    // الاحتفاظ بالصورة القديمة
    $imagePath = $post->image;

    // رفع صورة جديدة إذا وُجدت
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('posts', 'public');
    }

    // تحديث البيانات
    $post->update([
        'title' => $request->title,
        'Description' => $request->Description,
        'image' => $imagePath,
        'user_id' => $request->user_id,
    ]);

    // تحديث الـ tags
    if ($request->has('tags')) {
        $post->tags()->sync($request->tags);
    }

    return redirect()->route('index')
                     ->with('update_success', 'Post updated successfully');
}

    public function delete(int $id)
{
    Post::findOrFail($id)->delete();

    return redirect()->route('index')
                     ->with('delete_success', 'Post deleted successfully');
}
}