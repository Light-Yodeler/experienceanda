<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Return paginated user list for DataTable (server-side).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::with('roles');

            // Global search
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $total = $query->count();

            // Ordering
            $orderColumn = ['id', 'name', 'email', 'created_at'][$request->input('order.0.column', 0)] ?? 'id';
            $orderDir    = $request->input('order.0.dir', 'asc');
            $query->orderBy($orderColumn, $orderDir);

            // Pagination
            $start  = $request->input('start', 0);
            $length = $request->input('length', 10);
            $users  = $query->offset($start)->limit($length)->get();

            $data = $users->map(function ($user) {
                $roles = $user->roles->pluck('name')->map(function ($role) {
                    $color = $role === 'admin' ? 'danger' : 'primary';
                    return "<span class='badge badge-{$color}'>{$role}</span>";
                })->implode(' ');

                return [
                    'id'         => $user->id,
                    'name'       => htmlspecialchars($user->name),
                    'email'      => htmlspecialchars($user->email),
                    'roles'      => $roles ?: '<span class="badge badge-secondary">No Role</span>',
                    'created_at' => $user->created_at->format('d M Y'),
                    'actions'    => $user->id,
                ];
            });

            return response()->json([
                'draw'            => intval($request->input('draw')),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data,
            ]);
        }

        $roles = Role::all();
        return view('admin.users.index', compact('roles'));
    }

    /**
     * Store a new user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat.',
            'user'    => $user->load('roles'),
        ]);
    }

    /**
     * Get user data for edit modal.
     */
    public function show(User $user)
    {
        return response()->json([
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->roles->first()?->name,
        ]);
    }

    /**
     * Update user data.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'exists:roles,name'],
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diperbarui.',
        ]);
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus.',
        ]);
    }
}
