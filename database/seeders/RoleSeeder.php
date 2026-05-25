<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Crée les 4 rôles OUKALAI + permissions de base (idempotent).
 *
 *   super_admin : équipe OUKALAI, gère toutes les associations
 *   admin       : Président / Trésorier d'une association
 *   moderator   : Secrétaire / responsable de commission
 *   member      : Adhérent
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()['cache']->forget('spatie.permission.cache');

        $permissions = [
            'associations.manage', 'associations.view',
            'members.view', 'members.create', 'members.update', 'members.delete', 'members.import', 'members.export',
            'commissions.manage',
            'campaigns.view', 'campaigns.manage',
            'payments.view', 'payments.refund',
            'messages.send', 'documents.manage',
            'votes.manage', 'votes.participate',
            'finances.view', 'finances.export',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin      = Role::firstOrCreate(['name' => 'admin',       'guard_name' => 'web']);
        $moderator  = Role::firstOrCreate(['name' => 'moderator',   'guard_name' => 'web']);
        $member     = Role::firstOrCreate(['name' => 'member',      'guard_name' => 'web']);

        $superAdmin->syncPermissions(Permission::all());

        $admin->syncPermissions([
            'members.view', 'members.create', 'members.update', 'members.delete', 'members.import', 'members.export',
            'commissions.manage',
            'campaigns.view', 'campaigns.manage',
            'payments.view', 'payments.refund',
            'messages.send', 'documents.manage',
            'votes.manage',
            'finances.view', 'finances.export',
        ]);

        $moderator->syncPermissions([
            'members.view', 'members.update', 'members.export',
            'campaigns.view',
            'payments.view',
            'messages.send', 'documents.manage',
            'finances.view',
        ]);

        $member->syncPermissions([
            'votes.participate',
        ]);

        $this->command->info('✔ 4 rôles OUKALAI + permissions seedés.');
    }
}
