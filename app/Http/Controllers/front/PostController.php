<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
        public function Search(Request $request)
{
    $SearchWord = $request->search;

$posts = Post::where('Description', 'like', '%' . $SearchWord . '%')->paginate(10)->withQueryString();
        
            return view('front.index', compact('posts'));
}
}
