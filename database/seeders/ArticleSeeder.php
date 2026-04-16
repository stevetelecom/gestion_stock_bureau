<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;  // Import du modèle Article

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Exemple pour une machine
    Article::create([
        'nom'              => 'MacBook Pro 14"',
        'categorie_id'     => 3, // Machines
        'quantite'         => 4,
        'quantite_min'     => 2,
        'etat'             => 'neuf',
        'numero_serie'     => 'MBP-2024-001',
        'date_acquisition' => '2026-01-12',
        'caracteristiques' => json_encode([
            'type'       => 'laptop',
            'marque'     => 'Apple',
            'modele'     => 'MacBook Pro M3',
            'processeur' => 'Apple M3 Pro',
            'ram'        => 16,
            'stockage'   => 512,
            'os'         => 'macOS Sonoma',
        ]),
    ]);

  // Exemple pour un équipement réseau
    Article::create([
        'nom'          => 'Switch Cisco Catalyst 24p',
        'categorie_id' => 4, // Réseau
        'quantite'     => 3,
        'quantite_min' => 1,
        'etat'         => 'neuf',
        'caracteristiques' => json_encode([
            'type'          => 'switch',
            'marque'        => 'Cisco',
            'modele'        => 'Catalyst 2960',
            'nb_ports'      => 24,
            'adresse_mac'   => 'AA:BB:CC:DD:EE:FF',
            'adresse_ip'    => '192.168.1.10',
        ]),
    ]);

    // Article en stock bas (pour tester les alertes)
    Article::create([
        'nom'          => 'Souris sans fil Logitech',
        'categorie_id' => 2, // Périphériques
        'quantite'     => 1,  // ← sous le seuil minimal de 3
        'quantite_min' => 3,
        'etat'         => 'bon_etat',
    ]);

    }
}
