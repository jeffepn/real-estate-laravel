<?php

namespace Jeffpereira\RealEstate\Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Jeffpereira\RealEstate\Models\Property\SubType;
use Jeffpereira\RealEstate\Tests\TestCase;

class SearchSubTypeTest extends TestCase
{
    use DatabaseMigrations;

    /**
     * @test
     * @group feature
     * @group now
     */
    public function it()
    {
        factory(SubType::class, 10)->create();
        $subTypesSearch = factory(SubType::class, 5)
            ->state('withTermSearch')
            ->create();

        $this->assertEquals(
            $subTypesSearch->pluck('id')->toArray(),
            SubType::search("subtypefdsf")->pluck('id')->toArray()
        );
    }
}
