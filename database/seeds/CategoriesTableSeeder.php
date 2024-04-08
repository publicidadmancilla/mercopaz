<?php

use App\Category;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::truncate();
        $category = new Category;

        $category->name = 'Snack y Restaurantes';
        $category->icon = '5dc32d701c593_1573072240.png';
        $category->description = 'Categoría de Snacks y Restaurantes';
        // $category->created_at = Carbon::now()->format('Y-m-d H:i:s');
        // $category->updated_at = Carbon::now()->format('Y-m-d H:i:s');
        $category->save();

        $category = new Category;
        $category->name = 'Turismo y Hotelería';
        $category->icon = '5dc331d910bb1_1573073369.png';
        $category->description = 'Categoría de Turismo';
        $category->save();

        $category = new Category;
        $category->name = 'Ropa y Accesorios';
        $category->icon = '5dd6c15d1bac1_1574355293.png';
        $category->description = 'Categoría de Ropa y Accesorios';
        $category->save();

        $category = new Category;
        $category->name = 'Servicios Profesionales';
        $category->icon = '5dd6c19265950_1574355346.png';
        $category->description = 'Categoría de Servicios Profesionales';
        $category->save();

        $category = new Category;
        $category->name = 'Salud y Belleza';
        $category->icon = '5dd6c1eb68950_1574355435.png';
        $category->description = 'Categoría de Salud y Belleza';
        $category->save();

        $category = new Category;
        $category->name = 'Educación y Formación';
        $category->icon = '5dd6c2106b270_1574355472.png';
        $category->description = 'Categoría de Educación y Formación';
        $category->save();
    }
}
