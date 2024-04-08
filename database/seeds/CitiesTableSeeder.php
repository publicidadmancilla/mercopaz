<?php

use App\City;
use Illuminate\Database\Seeder;

class CitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        City::truncate();
        $city = new City;

        $city->name = 'La Paz';
        $city->state = 4;
        $city->save();

        $city = new City;
        $city->name = 'El Alto';
        $city->state = 4;
        $city->save();

        $city = new City;
        $city->name = 'Cochabamba';
        $city->state = 3;
        $city->save();

        $city = new City;
        $city->name = 'Santa Cruz';
        $city->state = 8;
        $city->save();

        $city = new City;
        $city->name = 'Oruro';
        $city->state = 5;
        $city->save();

        $city = new City;
        $city->name = 'Potosí';
        $city->state = 8;
        $city->save();

        $city = new City;
        $city->name = 'Cobija';
        $city->state = 6;
        $city->save();
        
        $city = new City;
        $city->name = 'Trinidad';
        $city->state = 1;
        $city->save();

        $city = new City;
        $city->name = 'Sucre';
        $city->state = 2;
        $city->save();

        $city = new City;
        $city->name = 'Tarija';
        $city->state = 9;
        $city->save();

    }
}
