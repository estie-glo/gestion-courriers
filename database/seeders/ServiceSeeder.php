<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['nom' => 'Ressources Humaines', 'code' => 'RH', 'description' => 'Gestion du personnel'],
            ['nom' => 'Comptabilité', 'code' => 'COMPTA', 'description' => 'Gestion financière'],
            ['nom' => 'Informatique', 'code' => 'IT', 'description' => 'Systèmes informatiques'],
            ['nom' => 'Service Courrier', 'code' => 'COURRIER', 'description' => 'Gestion courriers'],
            ['nom' => 'Direction Générale', 'code' => 'DG', 'description' => 'Direction générale'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['code' => $service['code']], $service);
        }

        $this->command->info('✅ 5 services créés');
    }
}