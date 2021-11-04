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
use Jeffpereira\RealEstate\Tests\TestCase;

class BusinessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * @group unit
     */
    public function slug_is_defined_per_name_of_business()
    {
        $business = factory(Business::class)->create(['name' => "Nome teste de negócio"]);
        $this->assertEquals('nome-teste-de-negocio', $business->slug);
    }

    /**
     * @test
     * @group unit
     */
    public function is_name_of_unique_must_be_unique()
    {
        $business = factory(Business::class)->create(['name' => "Nome teste de negócio"]);
        $this->assertEquals('nome-teste-de-negocio', $business->slug);
        $codeError = null;
        try {
            $business = factory(Business::class)->create(['name' => "Nome teste de negócio"]);
            $this->assertEquals('nome-teste-de-negocio', $business->slug);
        } catch (QueryException $ex) {
            $codeError = $ex->getCode();
        }
        $this->assertEquals('23000', $codeError);
    }

    /**
     * @test
     * @group unit
     */
    // public function a_business_can_have_one_or_more_properties()
    // {
    //     $business = factory(Business::class)->create();
    //     $business->properties()->save(factory(Property::class)->make());
    //     $this->assertEquals(1, $business->properties->count());
    //     $business->properties()->saveMany(factory(Property::class, 20)->make());
    //     $this->assertEquals(21, $business->refresh()->properties->count());
    // }
}
