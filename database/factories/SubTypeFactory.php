<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use Jeffpereira\RealEstate\Models\Property\SubType;
use Faker\Generator as Faker;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Jeffpereira\RealEstate\Models\Property\Type;

$factory->define(SubType::class, function (Faker $faker) {
    return [
        'name' => Str::limit($faker->unique()->name(), 30, ''),
        'type_id' => function () {
            return factory(Type::class)->create()->id;
        },
    ];
});

$factory->state(SubType::class, 'withTermSearch', function (Faker $faker) {
    return [
        'name' =>  Str::limit(Str::replaceFirst(' ', " search subtype ", $faker->unique()->name()), 30, '')
    ];
});
