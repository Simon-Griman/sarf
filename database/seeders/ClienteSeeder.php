<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::create([
            'nombre' => 'Comercial Los Andes, C.A.',
            'rif' => 'J-12345678-9',
            'direccion' => 'Av. Bolívar, Valencia, Carabobo',
            'telefono' => '02415551234',
        ]);

        Cliente::create([
            'nombre' => 'Distribuidora El Centro, C.A.',
            'rif' => 'J-23456789-0',
            'direccion' => 'Calle Comercio, Maracay, Aragua',
            'telefono' => '02435555678',
        ]);

        Cliente::create([
            'nombre' => 'Servicios del Caribe, C.A.',
            'rif' => 'J-34567890-1',
            'direccion' => 'Av. La Marina, Puerto La Cruz, Anzoátegui',
            'telefono' => '02815559012',
        ]);
    }
}
