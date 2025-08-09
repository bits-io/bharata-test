<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of Operator users.
     */
    public function index()
    {
        $users = User::where('role', RoleEnum::Operator->value)
                    ->latest()
                    ->paginate(10);

        return view('apps.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new Operator user.
     */
    public function create()
    {
        return view('apps.user.create.index');
    }

    /**
     * Store a newly created Operator user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => RoleEnum::Operator->value,
        ]);

        return redirect()->route('user.index')->with('success', 'Operator created successfully.');
    }

    /**
     * Display the specified Operator user.
     */
    public function show(string $id)
    {
        $user = User::where('role', RoleEnum::Operator->value)->findOrFail($id);
        return view('apps.user.show.index', compact('user'));
    }

    /**
     * Show the form for editing the specified Operator user.
     */
    public function edit(string $id)
    {
        $user = User::where('role', RoleEnum::Operator->value)->findOrFail($id);
        return view('apps.user.edit.index', compact('user'));
    }

    /**
     * Update the specified Operator user.
     */
    public function update(Request $request, string $id)
    {
        $user = User::where('role', RoleEnum::Operator->value)->findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => [
                'required', 'string', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id)
            ],
            'email'    => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = $request->only(['name', 'username', 'email']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Operator updated successfully.');
    }

    /**
     * Remove the specified Operator user.
     */
    public function destroy(string $id)
    {
        $user = User::where('role', RoleEnum::Operator->value)->findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Operator deleted successfully.');
    }
}
