<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::create([
            'nombre' => 'PDVSA PETRÓLEO, S.A.',
            'rif' => 'J-001230726',
            'direccion' => 'Edif. PDVSA, Torre Este P.H. Av. Libertador con calle Empalme. La Campiña, Caracas',
            'telefono' => '02127083117',
        ]);
    }
}
