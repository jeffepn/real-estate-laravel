<?php

namespace Jeffpereira\RealEstate\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Jeffpereira\RealEstate\Models\Property\Property;
use Jeffpereira\RealEstate\Models\Property\SubType;
use Jeffpereira\RealEstate\Models\Property\Type;
use Jeffpereira\RealEstate\Services\Property\PropertyService;
use Jeffpereira\RealEstate\Tests\TestCase;
use Illuminate\Support\Str;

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
     */
    public function searchWithSuccess()
    {
        $type = factory(Type::class)->create(['name' => "outro caso"]);
        $subType = factory(SubType::class)->create(['name' => "um exemplo especifico"]);

        $propertiesCreateWithType = factory(Property::class, rand(2, 4))
            ->create([
                'sub_type_id' => factory(SubType::class)->create(['type_id' => $type->id])->id
            ]);

        $propertiesCreateWithSubType = factory(Property::class, rand(2, 4))
            ->create(['sub_type_id' => $subType->id]);

        $propertiesCreateWithTypeAndSubType = factory(Property::class, rand(2, 4))
            ->create([
                'sub_type_id' => factory(SubType::class)
                    ->create([
                        'type_id' => $type->id, 'name' => 'será que acha'
                    ])->id
            ]);

        // Test with string in Type
        // $this->assertEqualsCanonicalizing(
        //     array_merge(
        //         $propertiesCreateWithType->pluck('id')->toArray(),
        //         $propertiesCreateWithTypeAndSubType->pluck('id')->toArray(),
        //     ),
        //     $this->propertyService
        //         ->setParamsSearch(['search' => 'caso'])
        //         ->search()
        //         ->pluck('id')
        //         ->toArray()
        // );
        // // Test with string in Type
        $this->assertEqualsCanonicalizing(
            $propertiesCreateWithSubType->pluck('id')->toArray(),
            $this->propertyService
                ->setParamsSearch(['search' => Str::upper('exemplo especifico')])
                ->search()
                ->pluck('id')
                ->toArray()
        );
        // Test with string in Type and Subtype
        // $this->assertEqualsCanonicalizing(
        //     array_merge(
        //         $propertiesCreateWithType->pluck('id')->toArray(),
        //         $propertiesCreateWithTypeAndSubType->pluck('id')->toArray(),
        //     ),
        //     array_merge(
        //         $this->propertyService
        //             ->setParamsSearch(['search' => 'exemplo especi'])
        //             ->search()
        //             ->pluck('id')
        //             ->toArray()
        //     )
        // );
    }
}
