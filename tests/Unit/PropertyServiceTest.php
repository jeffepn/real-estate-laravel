<?php

namespace Jeffpereira\RealEstate\Tests\Unit;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Jeffpereira\RealEstate\Http\Requests\Property\BusinessRequest;
use Jeffpereira\RealEstate\Models\Property\Business;
use Jeffpereira\RealEstate\Models\Property\Property;
use Jeffpereira\RealEstate\Models\Property\SubType;
use Jeffpereira\RealEstate\Tests\TestCase;

class PropertyServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @var PropertyService
     */
    private $propertyService;

    public function setup(): void
    {
        parent::setup();
        $this->propertyService = app(PropertyServcie::class);
    }
    /**
     * @test
     * @group service
     * @group property-service
     */
    public function test_success_store()
    {
        $property = $this->propertyService->create([]);
        $this->assertInstanceOf(Property::class, get_class($property));
    }
}
