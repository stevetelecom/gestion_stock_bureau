<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // Import du modèle Category

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code'    => '16',
                'libelle' => 'Tables',
                'seuil'   => 1,
                'icone'   => 'bi bi-table'
            ],
            [
                'code'    => '12',
                'libelle' => 'Équipements réseau',
                'seuil'   => 1,
                'icone'   => 'bi bi-router'
            ],
            [
                'code'    => '90',
                'libelle' => 'Ordinateurs',
                'seuil'   => 1,
                'icone'   => 'bi bi-laptop'
            ],
            [
                'code'    => '80',
                'libelle' => 'Téléphones',
                'seuil'   => 1,
                'icone'   => 'bi bi-telephone'
            ],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
