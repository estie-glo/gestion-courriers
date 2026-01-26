<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Service;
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
        $serviceIT = Service::where('code', 'IT')->first();
        $serviceCourrier = Service::where('code', 'COURRIER')->first();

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

        User::firstOrCreate(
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
        //  Affichage dans la console après la création
        $this->command->info(' Comptes créés :');
        $this->command->info('Admin        : admin@administration.cm / password');
        $this->command->info('Secrétariat  : secretariat@administration.cm / password');
        $this->command->info('Responsable  : responsable.rh@administration.cm / password');
        $this->command->info('Agent        : agent@administration.cm / password');
    }
}
