<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

  
  

    public function index()
    {
        $users=user::orderByDesc('id')->paginate();
        return view ('users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');  
          }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'password' => 'required|min:6',
    'type' => 'required|string|in:Admin,User',
]);

User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),
    'type' => $request->type
   
]);
    return back()->with('success', 'New User added successfully');

    }

    /**
     * Display the specified resource.
     */
  public function posts(string $id)
{
    $user = User::findOrFail($id);

    $posts = $user->posts;

    return view('users.posts', compact('posts','user'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user=user::findOrFail($id);
        return view('users.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',

        'email' => [
            'required',
            'email',
            Rule::unique('users')->ignore($user->id),
        ],

        'password' => 'nullable|min:6',

        'type' => 'required|string|in:Admin,User',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'type' => $request->type,
        'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
           
           
    ]);

    return redirect()->back()->with('update_success', 'User updated successfully');
}

 public function destroy(int $id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()->route('users.index')
        ->with('delete_success', 'User deleted successfully');
}
}