<?php

use App\Tag;
use Illuminate\Database\Seeder;

class TagsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        Tag::truncate();
        $tag = new Tag;

        $tag->name = 'Herramientas';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Utencilios';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Ropa';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Moda';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Salud';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Receta';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Snack';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Cursos';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Infantiles';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Niños';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Dibujos';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Turismo';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Restaurante';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Escolar';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Libros';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Abarrote';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Tienda';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Almacen';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Mercado';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Salon de Belleza';
        $tag->save();

        $tag = new Tag;
        $tag->name = 'Autos';
        $tag->save();
    }
}
