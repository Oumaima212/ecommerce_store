<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Croissant au Beurre
        $product = Product::create([
            'sku' => 'PAT001',
            'name' => 'Croissant au Beurre',
            'description' => 'Croissant léger et feuilleté, préparé avec du beurre frais.',
            'image' => 'images/croissant.webp',
            'price' => 5.00,
            'collection_id' => 1, // Boulangerie
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/croissant.webp'],
            ['image_path' => 'images/croissant1.jpg'],
            ['image_path' => 'images/croissant2.jpg'],
        ]);

        // Tarte aux Fruits
        $product = Product::create([
            'sku' => 'PAT002',
            'name' => 'Tarte aux Fruits',
            'description' => 'Tarte sucrée garnie de fruits frais de saison.',
            'image' => 'images/tarte_fruits.jpg',
            'price' => 20.00,
            'collection_id' => 2, // Pâtisserie
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/tarte_fruits.jpg'],
            ['image_path' => 'images/tarte_fruits1.jpg'],
            ['image_path' => 'images/tarte_fruits2.jpg'],
        ]);

        // Gâteau au Chocolat
        $product = Product::create([
            'sku' => 'PAT003',
            'name' => 'Gâteau au Chocolat',
            'description' => 'Gâteau moelleux au chocolat noir intense, parfait pour toutes les occasions.',
            'image' => 'images/gateau_chocolat.jpg',
            'price' => 25.00,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/gateau_chocolat.jpg'],
            ['image_path' => 'images/gateau_chocolat1.jpg'],
            ['image_path' => 'images/gateau_chocolat2.jpg'],
        ]);

        // Glace Vanille
        $product = Product::create([
            'sku' => 'PAT004',
            'name' => 'Glace',
            'description' => 'Glace crémeuse aux saveurs gourmandes.',
            'image' => 'images/glace.jpg',
            'price' => 8.00,
            'collection_id' => 3, // Glace
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/glace.jpg'],
            ['image_path' => 'images/glace1.jpg'],
            ['image_path' => 'images/glace2.jpg'],
        ]);

        // Corne de gazelle
        $product = Product::create([
            'sku' => 'PAT005',
            'name' => 'Corne de gazelle',
            'description' => 'Délicieux gâteau marocain traditionnel, à base d’amandes et parfumé à la fleur d’oranger.',
            'image' => 'images/corne_gazelle.jpg',
            'price' => 4.00,
            'collection_id' => 4, // Beldi
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/corne_gazelle.jpg'],
            ['image_path' => 'images/corne_gazelle1.jpg'],
            ['image_path' => 'images/corne_gazelle2.jpg'],
        ]);

        // Sandwich Salé
        $product = Product::create([
            'sku' => 'PAT006',
            'name' => 'Sandwich Salé',
            'description' => 'Sandwich préparé avec des ingrédients frais et savoureux.',
            'image' => 'images/sandwich_sale.jpg',
            'price' => 10.00,
            'collection_id' => 5, // Salé
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/sandwich_sale.jpg'],
            ['image_path' => 'images/sandwich_sale1.jpg'],
            ['image_path' => 'images/sandwich_sale2.jpg'],
        ]);

        // Cookies
        $product = Product::create([
            'sku' => 'PAT007',
            'name' => 'Cookies',
            'description' => 'Cookies moelleux aux pépites de chocolat.',
            'image' => 'images/cookies.jpg',
            'price' => 3.50,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/cookies.jpg'],
        ]);

        // Tiramisu
        $product = Product::create([
            'sku' => 'PAT008',
            'name' => 'Tiramisu',
            'description' => 'Dessert italien crémeux au café et mascarpone.',
            'image' => 'images/tiramisu.jpg',
            'price' => 12.00,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/tiramisu.jpg'],
        ]);

        // Crêpe Salée
        $product = Product::create([
            'sku' => 'PAT009',
            'name' => 'Crêpe Salée',
            'description' => 'Crêpe garnie de jambon, fromage et légumes frais.',
            'image' => 'images/crepe_sale.jpg',
            'price' => 8.00,
            'collection_id' => 5,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/crepe_sale.jpg'],
        ]);

        // Ghriba Beldi
        $product = Product::create([
            'sku' => 'PAT010',
            'name' => 'Ghriba Beldi',
            'description' => 'Petits biscuits marocains sablés et parfumés.',
            'image' => 'images/ghriba_beldi.jpg',
            'price' => 3.00,
            'collection_id' => 4,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/ghriba_beldi.jpg'],
        ]);

        // Bombolonni
        $product = Product::create([
            'sku' => 'PAT011',
            'name' => 'Bombolonni',
            'description' => 'Beignets italiens sucrés et moelleux, saupoudrés de sucre glace.',
            'image' => 'images/bombolonni.jpg',
            'price' => 5.00,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/bombolonni.jpg'],
        ]);

        // Macarons
        $product = Product::create([
            'sku' => 'PAT012',
            'name' => 'Macarons',
            'description' => 'Petits gâteaux délicats aux couleurs et saveurs variées.',
            'image' => 'images/macarons.jpg',
            'price' => 2.50,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/macarons.jpg'],
        ]);

        // Flan
        $product = Product::create([
            'sku' => 'PAT013',
            'name' => 'Flan',
            'description' => 'Dessert crémeux au caramel.',
            'image' => 'images/flan.jpg',
            'price' => 6.00,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/flan.jpg'],
        ]);

        // Cupcake
        $product = Product::create([
            'sku' => 'PAT014',
            'name' => 'Cupcake',
            'description' => 'Petit gâteau individuel décoré avec crème et toppings.',
            'image' => 'images/cupcake.jpg',
            'price' => 4.50,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/cupcake.jpg'],
        ]);

        // Donuts
        $product = Product::create([
            'sku' => 'PAT015',
            'name' => 'Donuts',
            'description' => 'Beignet moelleux glacé au sucre ou au chocolat.',
            'image' => 'images/donuts.jpg',
            'price' => 3.50,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/donuts.jpg'],
        ]);

        // Cake Fraise
        $product = Product::create([
            'sku' => 'PAT016',
            'name' => 'Cake Fraise',
            'description' => 'Gâteau moelleux garni de fraises fraîches et crème.',
            'image' => 'images/cake_fraise.jpg',
            'price' => 18.00,
            'collection_id' => 2,
        ]);
        $product->images()->createMany([
            ['image_path' => 'images/cake_fraise.jpg'],
        ]);
    }
}
