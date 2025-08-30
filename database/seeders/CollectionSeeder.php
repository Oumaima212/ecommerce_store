<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Collection; // ou Specialite selon ton modèle

class CollectionSeeder extends Seeder
{
    public function run()
    {
        $specialites = [
            [
                'name' => 'Boulangerie',
                'slug' => 'boulangerie',
                'description' => 'Pain artisanal, croissants croustillants et baguettes dorées au four.',
                'image' => 'images/boulangerie.png',
            ],
            [
                'name' => 'Pâtisserie',
                'slug' => 'patisserie',
                'description' => 'Délices sucrés raffinés : tartes, éclairs, mille-feuilles et gâteaux.',
                'image' => 'images/pâtisserie2.png',
            ],
            [
                'name' => 'Glace',
                'slug' => 'glace',
                'description' => 'Glaces artisanales aux saveurs gourmandes et sorbets fruités.',
                'image' => 'images/glace.png',
            ],
            [
                'name' => 'Beldi',
                'slug' => 'beldi',
                'description' => 'Recettes traditionnelles marocaines : msemen, harcha, baghrir.',
                'image' => 'images/beldi.png',
            ],
            [
                'name' => 'Salé',
                'slug' => 'sale',
                'description' => 'Quiches, pizzas, mini sandwiches et variétés de snacks salés.',
                'image' => 'images/sale.png',
            ],
            [
                'name' => 'Occasions',
                'slug' => 'occasions',
                'description' => 'Gâteaux de mariage, anniversaires et fêtes spéciales réalisés sur mesure pour vos moments inoubliables.',
                'image' => 'images/occasions.png',
            ],
        ];

        foreach ($specialites as $specialite) {
            Collection::create($specialite); // ou Specialite::create selon ton modèle
        }
    }
}
