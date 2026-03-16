<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubproductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('subproductos')->insert([
            [
                'descripcion' => 'Aserrin',
                'unidad' => 'Kg',
                'p1_id_rubro' => 36101, // ID del producto relacionado
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'descripcion' => 'Viruta',
                'unidad' => 'Bolsa',
                'p1_id_rubro' => 20220, // ID del producto relacionado
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
