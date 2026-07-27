<?php

namespace App\Http\Controllers\front;
use App\Mail\SendMail;
use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Mail\SendMessage;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::orderByDesc('id')->paginate(10);
        $users= User::orderByDesc('id')->paginate(10);

        
        return view('front.index', compact('posts','users'));
    }

     public function about()
    {        
        return view('front.about');
    }


     public function contact()
{
    return view('front.contact');
}

public function send(Request $request)
{
    $data = $request->validate([
        'name'    => 'required|string|min:4|max:50',
        'email'   => 'required|email|min:10|max:50',
        'phone'   => 'required|digits_between:8,15',
        'message' => 'required|string|min:10|max:500',
    ]);


try{
Mail::to(env('MAIL_FROM_ADDRESS'))->send(new SendMessage($data));
}
catch(Exception $error)
{
    return back()->withErrors('email failed to send');

}
    return back()->with('success', 'Message Sent Successfully');

}
}
