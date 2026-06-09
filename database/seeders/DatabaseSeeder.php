<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $environment = env('APP_ENV');
        if ($environment == 'production') {
            $users = ['admin'];
        } else {
            $users = ['admin', 'nakes', 'user'];
        }
        $dataUsers = [];

        $dataUsers = [];
        for ($i = 0; $i < count($users); $i++) {
            $email = strtolower($users[$i]);
            array_push($dataUsers, [
                'name' => str_replace('_', ' ', $users[$i]),
                'email' => str_replace(' ', '-', $email) . '@gmail.com',
                'phone' => '082' . random_int(30000000, 99999999),
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s'),
            ]);
        }

        User::insert($dataUsers);

        $authorities = config('permission.authorities');
        $permission = [];
        $adminPermissions = [];
        $usersPermissions = [];
        $listPermissions = [];

        foreach ($authorities as $label => $permissions) {
            foreach ($permissions as $permission) {
                $listPermissions[] = [
                    'name' => $permission,
                    'guard_name' => 'web',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                $adminPermissions[] = $permission;

                if (in_array($label, ['manage_myprofile'])) {
                    if (!in_array($permission, ['upate-myprofile', 'detail-myprofile'])) {
                        $usersPermissions[] = $permission;
                    }
                }
            }
        }

        Permission::insert($listPermissions);

        // Role
        $admin = Role::create([
            'name' => 'admin',
            'guard_name' => 'web',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $nakes = Role::create([
            'name' => 'nakes',
            'guard_name' => 'web',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $user = Role::create([
            'name' => 'user',
            'guard_name' => 'web',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Role Permission
        $admin->givePermissionTo($adminPermissions);
        if ($environment != 'production') {
            $user->givePermissionTo($usersPermissions);
        }

        // $role->givePermissionTo($permission);
        // $permission->assignRole($role);

        User::find(1)->assignRole($admin);
        User::find(2)->assignRole($nakes);
        User::find(3)->assignRole($user);

        // Assign Role
        // User::find(1)->assignRole('1');

        // if ($environment != 'production') {
        //     User::find(2)->assignRole('2');
        //     User::find(3)->assignRole('3');
        // }

        $this->call([
            ScreeningQuestionSeeder::class,
        ]);
    }
}
