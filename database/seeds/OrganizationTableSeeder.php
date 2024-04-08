<?php

use App\Organization;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB

class OrganizationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	DB::table('organizations')->insert([
            'name' => Str::random(10),
            'description' => Str::random(60),
            'logo' => Str::random(8).'.jpg',
            'address' => Str::random(20),
            'telephone' => Str::random(8),
            'category_id' => 1,
        ]);
    }
}
