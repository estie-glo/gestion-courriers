<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['nom' => 'Ressources Humaines', 'code' => 'RH'],
            ['nom' => 'Informatique', 'code' => 'IT'],
            ['nom' => 'Courrier', 'code' => 'COURRIER'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['code' => $service['code']], $service);
        }
    }
}
