<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('nom', 'Administrateur')->first();
        $secretariatRole = Role::where('nom', 'Secrétariat')->first();
        $responsableRole = Role::where('nom', 'Responsable')->first();
        $agentRole = Role::where('nom', 'Agent')->first();

        $serviceRH = Service::where('code', 'RH')->first();
        $serviceCourrier = Service::where('code', 'COURRIER')->first();

        // Admin
        User::firstOrCreate(
            ['email' => 'admin@administration.cm'],
            [
                'name' => 'Admin',
                'prenom' => 'System',
                'telephone' => '+237600000000',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        // Secrétariat
        User::firstOrCreate(
            ['email' => 'secretariat@administration.cm'],
            [
                'name' => 'Secretariat',
                'prenom' => 'Principal',
                'telephone' => '+237600000001',
                'password' => Hash::make('password'),
                'role_id' => $secretariatRole->id,
                'service_id' => $serviceCourrier->id,
                'is_active' => true,
            ]
        );

        // Responsable RH
        $responsableRH = User::firstOrCreate(
            ['email' => 'responsable.rh@administration.cm'],
            [
                'name' => 'Responsable',
                'prenom' => 'RH',
                'telephone' => '+237600000002',
                'password' => Hash::make('password'),
                'role_id' => $responsableRole->id,
                'service_id' => $serviceRH->id,
                'is_active' => true,
            ]
        );

        $serviceRH->update(['responsable_id' => $responsableRH->id]);

        // Agent
        User::firstOrCreate(
            ['email' => 'agent@administration.cm'],
            [
                'name' => 'Agent',
                'prenom' => 'Test',
                'telephone' => '+237600000003',
                'password' => Hash::make('password'),
                'role_id' => $agentRole->id,
                'service_id' => $serviceRH->id,
                'is_active' => true,
            ]
        );

        $this->command->info('✅ 4 utilisateurs créés');
    }
}