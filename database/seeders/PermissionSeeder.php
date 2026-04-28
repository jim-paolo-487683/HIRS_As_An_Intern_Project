<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'Read',
                'tag'  => 'read',
            ],
            [
                'name' => 'View',
                'tag'  => 'view',
            ],
            [
                'name' => 'Create',
                'tag'  => 'create',
            ],
            [
                'name' => 'Update',
                'tag'  => 'update',
            ],
            [
                'name' => 'Delete',
                'tag'  => 'delete',
            ],
            [
                'name' => 'Check',
                'tag'  => 'check',
            ],
            [
                'name' => 'Approve',
                'tag'  => 'approve',
            ],
            [
                'name' => 'Cancel',
                'tag'  => 'cancel',
            ],
            [
                'name' => 'Print',
                'tag'  => 'print',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['tag' => $permission['tag']],
                $permission
            );
        }
    }
}
