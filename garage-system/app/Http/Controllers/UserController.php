<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
     public function index()
    {
        $users = User::all();

        return view('/users.index', compact('users'));
    }

    public function create()
    {
        $users = User::all();
        return view('/users.create', compact('users'));
    }

    public function store(Request $request)
    {
    

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,

            
        ]);

        return redirect('/users')->with('success','User created successfully.');

    }

     // Delete user
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect('/users/create')
        ->with('successs','User deleted successfully');
    }

    public function edit($id)
{
    $user = User::findOrFail($id);

    return view('users.edit', compact('user'));
}

    public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('users.edit', $user->id)
                     ->with('success', 'User updated successfully.');
}

}
