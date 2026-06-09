<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // untuk middleware bawaan
            'auth',
            new Middleware('permission:show-users', only: ['index']),
            new Middleware('permission:detail-users', only: ['show']),
            new Middleware('permission:delete-users', only: ['destroy']),
            new Middleware('permission:create-users', only: ['create', 'store']),
            new Middleware('permission:update-users', only: ['edit', 'update']),
        ];
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::all();
            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('role', function ($users) {
                    return $users->roles->first()->name ?? '<b style="color:red">TIDAK ADA ROLE<b>';
                })
                ->addColumn('action', function ($users) {
                    return '<div class="btn-group" role="group" aria-label="Basic example">
                <a href="' . route('admin.users.edit', $users->id) . '"
                    class="btn btn-warning"><i class="fs-4 ti ti-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-danger"
                        id="btn-delete-user" data-nama="' . $users->name . '"
                        data-id="' . $users->id . '"><i
                            class="fs-4 ti ti-trash"></i></a>
            </div>';
                })
                // tambahakan untuk render HTML yg ada di dlm colums
                ->rawColumns(['action', 'role'])
                ->make(true);
        }

        return view('user.index', compact('request'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('user.create', compact('roles'));
    }

    public function store(Request $request)
    {


        $request->validate([
            'name' => 'required|min:4|max:40',
            'email' => 'required|unique:users,email|max:40',
            'phone' => 'unique:users,phone',
            'role' => 'required',
            'password' => 'required|min:5',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        $role = intval($request->role);
        $user->assignRole($role);

        return redirect()->route('admin.users.index')->with('status', 'User Berhasil Ditambahkan');
    }

    public function edit(User $user)
    {
        return view('user.edit', [
            'user' => $user->findOrFail($user->id),
            'roles' => Role::all(),
            'roleSelected' => $user->roles->first()
        ]);
    }

    public function update(Request $request, User $user)
    {

        if ($user->email != $request->email) {
            $request->validate([
                'email' => 'required|unique:users,email|max:40',
            ]);
        }
        $request->validate([
            'name' => 'required|min:4|max:40',
            'phone' => [Rule::unique('users')->ignore($user)],
            'roles' => 'required',
            'password' => 'confirmed',
        ], [
            'confirmed' => 'Konfirmasi password tidak sesuai'
        ]);
        if ($request->password != null) {
            $request->validate([
                'password' => 'confirmed|min:6'
            ]);
            $password = Hash::make($request->password);
        } else {
            $password = $request->old_pass;
        }
        User::find($user->id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $password,
        ]);
        $role = intval($request->roles);
        $user->syncRoles($role);
        return redirect()->route('admin.users.index')->with('status', 'User Berhasil Diubah');
    }

    public function destroy(User $user)
    {
        $userName = strtoupper($user->name);
        $role = $user->roles->first()->name;
        if (strtolower($role) == 'admin') {
            return response()->json([
                'success' => false,
                'message' => "TIDAK BISA HAPUS ADMIN"
            ]);
        } else {
            $user->removeRole($user->roles->first());
            $user->delete();
            return response()->json([
                'success' => true,
                'message' => "USER $userName BERHASIL DIHAPUS!.",
            ]);
        }
    }
}
