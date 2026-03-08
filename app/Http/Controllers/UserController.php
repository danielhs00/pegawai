<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        $users = User::with('role')->get();
        $roles  = Role::all();
        return view('user.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request){
        $request->validate([
            'role_id'   => 'required|exists:roles,id',
            'user_id'   => 'required'
        ]);

        $userId = $request->user_id;
        $roleId = $request->role_id;

        $user = User::find($userId);
        $user->role_id = $roleId;
        $user->save();

        toast('Role berhasil di ganti', 'success');
        return redirect()->route('users.index');
    }
}
