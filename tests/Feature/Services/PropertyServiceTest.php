<?php

namespace Jeffpereira\RealEstate\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Jeffpereira\RealEstate\Models\Property\Property;
use Jeffpereira\RealEstate\Models\Property\SubType;
use Jeffpereira\RealEstate\Models\Property\Type;
use Jeffpereira\RealEstate\Services\Property\PropertyService;
use Jeffpereira\RealEstate\Tests\TestCase;

class PropertyServiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    /**
     * @var PropertyService
     */
    private $propertyService;

    public function setUp(): void
    {
        parent::setUp();
        $this->propertyService = app(PropertyService::class);
    }

    /**
     * @test
     * @group feature
     * @group service
     * @group service-property
     * @group now
     */
    public function searchWithSuccess()
    {
        $type = factory(Type::class)->create(['name' => "type one"]);
        $subType = factory(SubType::class)->create(['name' => "subtype one"]);
        $propertiesCreateToSearch = factory(Property::class, 5)
            ->create(['sub_type_id' => $subType->id]);
        factory(Property::class, 5)->create();
        $this->assertEquals(
            $propertiesCreateToSearch
                ->pluck('id')
                ->toArray(),
            $this->propertyService
                ->setParamsSearch(['search' => 'type one'])
                ->search()
                ->pluck('id')
                ->toArray()
        );
    }
}
