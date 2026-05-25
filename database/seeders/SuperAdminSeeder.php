<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Crée le compte super_admin OUKALAI initial (idempotent).
 * Identifiants par défaut (À CHANGER en prod !) :
 *   email    : admin@oukalai.ci
 *   password : oukalai2026
 */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => env('SUPER_ADMIN_EMAIL', 'admin@oukalai.ci')],
            [
                'name'              => 'Super Admin OUKALAI',
                'first_name'        => 'Super',
                'last_name'         => 'Admin',
                'phone'             => env('SUPER_ADMIN_PHONE', '+22507000000'),
                'password'          => Hash::make(env('SUPER_ADMIN_PASSWORD', 'oukalai2026')),
                'email_verified_at' => now(),
                'is_active'         => true,
                'association_id'    => null,
                'membership_status' => 'active',
            ]
        );

        if (! $user->hasRole('super_admin')) {
            $user->syncRoles(['super_admin']);
        }

        $this->command->info("✔ Super admin OUKALAI prêt : {$user->email}");
    }
}
