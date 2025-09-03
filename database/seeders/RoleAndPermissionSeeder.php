<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Réinitialiser les caches de permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Créer les permissions de base
        $permissions = [
            'view dashboard',
            'manage books',
            'manage authors',
            'manage categories',
            'manage members',
            'manage borrowings',
            'manage settings',
            'manage reports',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Créer les rôles et leur assigner des permissions
        $adminRole = Role::findOrCreate('admin');
        $adminRole->givePermissionTo(Permission::all());

        $librarianRole = Role::findOrCreate('librarian');
        $librarianRole->givePermissionTo([
            'view dashboard',
            'manage books',
            'manage authors',
            'manage categories',
            'manage members',
            'manage borrowings',
            'manage reports',
        ]);

        $memberRole = Role::findOrCreate('member');
        $memberRole->givePermissionTo([
            'view dashboard',
            'manage borrowings',
        ]);

        // Créer un utilisateur 'admin' par défaut
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('123456789'), // Mot de passe par défaut
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole('admin');
    }

}
