<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('company')->where('company_id', Auth::user()->company_id)->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Available roles that a manager can create
        $availableRoles = ['secretary', 'cashier'];
        // owner can create manager as well (owner bypasses middleware check)
        if (Auth::user()->role === 'owner') {
            $availableRoles[] = 'manager';
        }

        return view('users.create', compact('availableRoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:owner,manager,secretary,cashier',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Manager may only create secretary or cashier
        $creator = Auth::user();
        $role = $request->role;

        if ($creator->role === 'manager' && ! in_array($role, ['secretary', 'cashier'], true)) {
            abort(403);
        }

        $password = $request->password ?: \Illuminate\Support\Str::random(10);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => $role,
            'company_id' => $creator->company_id,
        ]);

        return redirect()->route('users.index')->with('success', "Utilisateur créé. Mot de passe: $password");
    }
}
