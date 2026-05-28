<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Return paginated role list for DataTable (server-side).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Role::with('permissions');

            if ($search = $request->input('search.value')) {
                $query->where('name', 'like', "%{$search}%");
            }

            $total = $query->count();

            $orderDir = $request->input('order.0.dir', 'asc');
            $query->orderBy('name', $orderDir);

            $start  = $request->input('start', 0);
            $length = $request->input('length', 10);
            $roles  = $query->offset($start)->limit($length)->get();

            $data = $roles->map(function ($role) {
                $permissions = $role->permissions->pluck('name')->map(function ($p) {
                    return "<span class='badge badge-info badge-sm'>{$p}</span>";
                })->implode(' ');

                return [
                    'id'          => $role->id,
                    'name'        => htmlspecialchars($role->name),
                    'permissions' => $permissions ?: '<span class="text-muted">-</span>',
                    'users_count' => $role->users()->count(),
                    'actions'     => $role->id,
                ];
            });

            return response()->json([
                'draw'            => intval($request->input('draw')),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data,
            ]);
        }

        $permissions = Permission::all();
        return view('admin.roles.index', compact('permissions'));
    }

    /**
     * Get a single role for the edit modal.
     */
    public function show(Role $role)
    {
        return response()->json([
            'id'          => $role->id,
            'name'        => $role->name,
            'permissions' => $role->permissions->pluck('name'),
        ]);
    }

    /**
     * Store a new role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return response()->json([
            'success' => true,
            'message' => "Role '{$role->name}' berhasil dibuat.",
        ]);
    }

    /**
     * Update a role and sync permissions.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return response()->json([
            'success' => true,
            'message' => "Role '{$role->name}' berhasil diperbarui.",
        ]);
    }

    /**
     * Delete a role.
     */
    public function destroy(Role $role)
    {
        if (in_array($role->name, ['admin', 'user'])) {
            return response()->json([
                'success' => false,
                'message' => "Role '{$role->name}' tidak dapat dihapus karena merupakan role sistem.",
            ], 422);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil dihapus.',
        ]);
    }
}
