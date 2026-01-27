<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nom' => 'Administrateur', 'description' => 'Accès complet au système'],
            ['nom' => 'Secrétariat', 'description' => 'Enregistrement des courriers'],
            ['nom' => 'Responsable', 'description' => 'Gestion courriers du service'],
            ['nom' => 'Agent', 'description' => 'Traitement courriers affectés'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['nom' => $role['nom']], $role);
        }

        $this->command->info('✅ 4 rôles créés');
    }
}