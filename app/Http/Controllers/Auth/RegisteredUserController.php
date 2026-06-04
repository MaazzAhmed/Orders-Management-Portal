<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $departments = Department::all();
        $roles = Role::all();
        return view('auth.register', compact('departments', 'roles'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
            $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'username'      => ['required', 'string', 'max:255', 'unique:users,username'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id'       => ['required', 'exists:roles,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'phone_number'  => ['nullable', 'string', 'max:20'],
            'level'         => ['nullable', 'string', 'max:255'],
            'client_company'=> ['nullable', 'string', 'max:255'],
            'gender'        => ['nullable', 'in:Male,Female'],
            'bio'           => ['nullable', 'string'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],

        ]);

        // Profile image handle karo
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')
                                 ->store('profile-images', 'public');
        }

        // User create karo
        $user = User::create([
            'name'          => $request->name,
            'username'      => $request->username,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role_id'       => $request->role_id,
            'department_id' => $request->department_id,
            'phone_number'  => $request->phone_number,
            'level'         => $request->level,
            'client_company'=> $request->client_company,
            'gender'        => $request->gender,
            'bio'           => $request->bio,
            'profile_image' => $imagePath,
            'status'        => 'active',
        ]);

        // Spatie role assign karo
        $role = Role::findById($request->role_id);
        $user->assignRole($role->name);

                // Spatie — User-wise permissions assign
        // Admin ko permissions nahi deni — wo middleware mein bypass hoga
        if (!$user->hasRole('Admin') && $request->filled('permissions')) {
            $user->syncPermissions($request->permissions);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

}
