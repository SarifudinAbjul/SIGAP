<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // untuk middleware bawaan
            'auth',
            new Middleware('permission:show-roles', only: ['index']),
            new Middleware('permission:detail-roles', only: ['show']),
            new Middleware('permission:delete-roles', only: ['destroy']),
            new Middleware('permission:create-roles', only: ['create', 'store']),
            new Middleware('permission:update-roles', only: ['edit', 'update']),
        ];
    }

    public function index()
    {
        $roles = Role::all();
        return view('role.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authorities = config('permission.authorities');
        return view('role.create', compact('authorities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,',
            'permissions' => 'required'
        ]);

        $role = Role::create(['name' => strtolower($request->name)]);
        $role->givePermissionTo([$request->permissions]);
        return redirect()->route('admin.roles.index')->with('status', 'Role Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {

        return view('role.show', [
            'role' => $role,
            'authorities' => config('permission.authorities'),
            'rolePermissions' => $role->permissions->pluck('name')->toArray()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('role.edit', [
            'role' => $role,
            'authorities' => config('permission.authorities'),
            'permissionChecked' => $role->permissions->pluck('name')->toArray()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,' . $role->id,
            'permissions' => 'required'
        ]);

        $role->name = strtolower($request->name);
        $role->syncPermissions($request->permissions);
        $role->save();
        return redirect()->route('admin.roles.index')->with('status', 'Role Berhasil Di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {

        $userCount = User::with('roles')->get()->filter(
            fn($user) => $user->roles->where('id', $role->id)->toArray()
        )->count();

        $roleName = strtoupper($role->name);

        if (strtolower($role->name) == 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'TIDAK BOLEH MENGHAPUS ROLE ADMIN'
            ]);
        } elseif ($userCount !== 0) {
            return response()->json([
                'success' => false,
                'message' => "TIDAK BISA MENGHAPUS ROLE $roleName DIPAKAI $userCount USER"
            ]);
        } else {
            $role->revokePermissionTo($role->permissions);
            $role->delete();
            return response()->json([
                'success' => true,
                'message' => "ROLE $roleName BERHASIL DIHAPUS!.",
            ]);
        }
    }
}
