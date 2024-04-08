<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Organization;
use Illuminate\Support\Str;
use Faker\Generator as Faker;

$factory->define(Organization::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'description' => $faker->realText(60),
        'logo' => $faker->realtext(10).'.jpg',
        'address' => $faker->realtext(30),
        'category_id' => 1,
    ];
});
