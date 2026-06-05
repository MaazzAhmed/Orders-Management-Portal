<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $users = User::with(['department', 'primaryRole'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('department', function ($dept) use ($search) {
                            $dept->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('primaryRole', function ($role) use ($search) {
                            $role->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($query) use ($status) {
                $status = strtolower($status);

                if ($status === 'suspended') {
                    $status = 'suspend';
                }

                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)->withQueryString();;

        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['department', 'roles']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $permissions = Permission::all();
        $roles = Role::all();
        $departments = Department::all();

        return view('users.edit', compact('user', 'permissions', 'roles', 'departments'));
    }


    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'username'      => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email'         => ['required', 'email', 'unique:users,email,' . $user->id],
            'role_id'       => ['required', 'exists:roles,id'],
            'status'        => ['required', 'in:active,suspend'],
            'suspend_reason' => ['nullable', 'string'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'phone_number'  => ['nullable', 'string'],
            'gender'        => ['nullable', 'in:Male,Female'],
            'profile_image' => ['nullable', 'image'],
            'password'      => ['nullable', 'confirmed'],
        ]);

        // Image upload
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile-images', 'public');
            $user->profile_image = $imagePath;
        }
        $suspendReason = null;

        if ($request->status === 'suspend') {
            $request->validate([
                'suspend_reason' => ['required', 'string', 'min:3']
            ]);

            $suspendReason = $request->suspend_reason;
        }

        // Update basic fields
        $user->update([
            'name'          => $request->name,
            'username'      => $request->username,
            'email'         => $request->email,
            'role_id'       => $request->role_id,
            'department_id' => $request->department_id,
            'phone_number'  => $request->phone_number,
            'gender'        => $request->gender,
            'bio'           => $request->bio,
            'level'         => $request->level,
            'client_company' => $request->client_company,
            'status'        => $request->status,
            'suspend_reason' => $suspendReason,

        ]);

        // Password (optional)
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // 🔥 IMPORTANT — Spatie role sync
        $role = \Spatie\Permission\Models\Role::find($request->role_id);
        $user->syncRoles([$role->name]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function editPermissions(User $user)
    {
        $authUser = auth()->user();

        if (!$authUser->hasRole('Admin') && !$authUser->can('edit_user')) {
            abort(403);
        }

        $permissions = \Spatie\Permission\Models\Permission::pluck('name');

        return view('users.permissions', compact('user', 'permissions'));
    }


    public function updatePermissions(Request $request, User $user)
    {
        $authUser = auth()->user();

        if (!$authUser->hasRole('Admin') && !$authUser->can('edit_user')) {
            abort(403);
        }

        if ($user->hasRole('Admin')) {
            return back()->with('error', 'Admin cannot be changed');
        }

        $request->validate([
            'perm' => ['nullable', 'array'],
        ]);

        $permissions = [];

        foreach ($request->perm ?? [] as $perm => $value) {
            if ($value == 1) {
                $permissions[] = $perm;
            }
        }

        $user->syncPermissions($permissions);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('users.index')->with('success', 'Permissions updated successfully.');
    }




    public function destroy(User $user)
    {
        if ($user->hasRole('Admin')) {
            return back()->with('error', 'Admin cannot be deleted.');
        }

        if (auth()->id() == $user->id) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
