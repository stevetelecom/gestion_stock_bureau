<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Employe;  // Import du modèle Employe

class EmployeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $employes = [
        ['nom' => 'Dupont',  'prenom' => 'Jean',   'departement' => 'Informatique'],
        ['nom' => 'Soh',     'prenom' => 'Marie',  'departement' => 'Ressources Humaines'],
        ['nom' => 'Mbida',   'prenom' => 'Pierre', 'departement' => 'Comptabilité'],
        ['nom' => 'Atangana','prenom' => 'Paul',   'departement' => 'Direction'],
        ['nom' => 'Nkomo',   'prenom' => 'Claire', 'departement' => 'Marketing'],
    ];

    foreach ($employes as $e) {
        Employe::create($e);
    }
    
    }
}
