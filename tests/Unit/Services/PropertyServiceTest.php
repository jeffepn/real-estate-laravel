<?php

namespace Jeffpereira\RealEstate\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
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
     * @group unit
     * @group service
     * @group service-property
     */
    public function checkSetParams()
    {
        $this->propertyService->setParamsSearch([]);
        $this->assertEquals([], $this->propertyService->paramsSearch);
        $this->propertyService->setParamsSearch(['search' => "Text of search"]);
        $this->assertEquals(['search' => "Text of search"], $this->propertyService->paramsSearch);
        $this->propertyService->setParamsSearch(['search' => "Text of search", 'paginate' => 20]);
        $this->assertEquals(['search' => "Text of search", 'paginate' => 20], $this->propertyService->paramsSearch);
    }
}
