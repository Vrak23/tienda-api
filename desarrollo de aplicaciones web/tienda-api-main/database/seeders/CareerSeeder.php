<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Career;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        Career::create(['name' => 'Desarrollo de Software']);
        Career::create(['name' => 'Diseño Gráfico']);
        Career::create(['name' => 'Administración Industrial']);
        Career::create(['name' => 'Mecatrónica']);
        Career::create(['name' => 'Electrónica Industrial']);
        Career::create(['name' => 'Computación e Informática']);
        Career::create(['name' => 'Contabilidad']);
        Career::create(['name' => 'Administración de Empresas']);
        Career::create(['name' => 'Marketing']);
        Career::create(['name' => 'Diseño de Interiores']);
    }
}
