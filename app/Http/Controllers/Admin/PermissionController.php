<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Return all permissions for DataTable (server-side).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Permission::withCount('roles');

            if ($search = $request->input('search.value')) {
                $query->where('name', 'like', "%{$search}%");
            }

            $total = $query->count();

            $orderDir = $request->input('order.0.dir', 'asc');
            $query->orderBy('name', $orderDir);

            $start       = $request->input('start', 0);
            $length      = $request->input('length', 10);
            $permissions = $query->offset($start)->limit($length)->get();

            $data = $permissions->map(function ($permission) {
                return [
                    'id'          => $permission->id,
                    'name'        => htmlspecialchars($permission->name),
                    'roles_count' => $permission->roles_count,
                    'actions'     => $permission->id,
                ];
            });

            return response()->json([
                'draw'            => intval($request->input('draw')),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data,
            ]);
        }

        return view('admin.permissions.index');
    }

    /**
     * Store a new permission.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        $permission = Permission::create(['name' => $request->name, 'guard_name' => 'web']);

        return response()->json([
            'success' => true,
            'message' => "Permission '{$permission->name}' berhasil dibuat.",
        ]);
    }

    /**
     * Delete a permission.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return response()->json([
            'success' => true,
            'message' => 'Permission berhasil dihapus.',
        ]);
    }
}
