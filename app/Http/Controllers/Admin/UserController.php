<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function index()
{
    $users = \App\Models\User::with('service')->get();
    $services = \App\Models\Service::all();

    return view('admin.users.manage', compact('users', 'services'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
        'service_id' => 'required',
        'code_esquif' => 'required'
    ]);

    \App\Models\User::create([
        'name' => $request->name,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        'service_id' => $request->service_id,
        'role' => $request->role ?? 'user',
        'code_esquif' => $request->code_esquif
    ]);

    return redirect()->route('users.index');
}

public function update(Request $request, \App\Models\User $user)
{
    $request->validate([
        'name' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'service_id' => 'required',
        'code_esquif' => 'required'
    ]);

    $user->update([
        'name' => $request->name,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'service_id' => $request->service_id,
        'role' => $request->role,
        'code_esquif' => $request->code_esquif
    ]);

    if ($request->password) {
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);
    }

    return redirect()->route('users.index');
}
public function destroy(\App\Models\User $user)
{
    if ($user->id === auth()->id()) {
        return back()->with('error', 'You cannot delete yourself');
    }

    $user->delete();

    return redirect()->route('users.index');
}

}

