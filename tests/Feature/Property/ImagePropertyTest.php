<?php

namespace Jeffpereira\RealEstate\Tests\Feature\Property;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Jeffpereira\RealEstate\Models\Property\ImageProperty;
use Jeffpereira\RealEstate\Models\Property\Property;
use Jeffpereira\RealEstate\Tests\TestCase;
use Jeffpereira\RealEstate\Utilities\Helpers\ConfigHelper;
use Jeffpereira\RealEstate\Utilities\Terminologies;

class ImagePropertyTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * @test
     * @group image_property
     * @group image_property-store
     * @group image_property-webp
     */
    public function storeGeneratesWebpFormat()
    {
        $property = factory(Property::class)->create();
        $response = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('imovel.jpg', 800, 600)->size(200),
                ],
            ]
        );

        $response->assertStatus(Response::HTTP_CREATED);

        $imageProperty = ImageProperty::first();
        $extension = function_exists('imagewebp') ? 'webp' : 'jpg';
        $this->assertStringEndsWith('.' . $extension, $imageProperty->way);
        $this->assertStringEndsWith('.' . $extension, $imageProperty->thumbnail);
        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($imageProperty->way)
        );
        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($imageProperty->thumbnail)
        );
    }

    /**
     * @test
     * @group image_property
     * @group image_property-store
     */
    public function storeWithSuccess()
    {
        $property = factory(Property::class)->create();
        $response = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('imovel.jpg', 400, 300)->size(100),
                ],
            ]
        );

        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJson([
            'error' => false,
            'message' => Terminologies::get('all.common.save_data'),
        ]);
        $this->assertEquals(1, ImageProperty::where('property_id', $property->id)->count());
    }

    /**
     * @test
     * @group image_property
     * @group image_property-update
     * @group image_property-delete-files
     */
    public function updateDeletesOldImageFiles()
    {
        $property = factory(Property::class)->create();
        $storeResponse = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('antiga.jpg', 400, 300)->size(100),
                ],
            ]
        );
        $storeResponse->assertStatus(Response::HTTP_CREATED);

        $imageProperty = ImageProperty::first();
        $oldWay = $imageProperty->way;
        $oldThumbnail = $imageProperty->thumbnail;

        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($oldWay)
        );
        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($oldThumbnail)
        );

        $updateResponse = $this->patch(
            route('jp_realestate.api.image_property.update', $imageProperty->id),
            [
                'image' => UploadedFile::fake()->image('nova.jpg', 500, 400)->size(150),
            ]
        );

        $updateResponse->assertStatus(Response::HTTP_OK);

        $this->assertFalse(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($oldWay)
        );
        $this->assertFalse(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($oldThumbnail)
        );

        $imageProperty->refresh();
        $extension = function_exists('imagewebp') ? 'webp' : 'jpg';
        $this->assertStringEndsWith('.' . $extension, $imageProperty->way);
        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($imageProperty->way)
        );
    }

    /**
     * @test
     * @group image_property
     * @group image_property-destroy
     * @group image_property-delete-files
     */
    public function destroyDeletesImageFilesFromStorage()
    {
        $property = factory(Property::class)->create();
        $storeResponse = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('imovel.jpg', 400, 300)->size(100),
                ],
            ]
        );
        $storeResponse->assertStatus(Response::HTTP_CREATED);

        $imageProperty = ImageProperty::first();
        $way = $imageProperty->way;
        $thumbnail = $imageProperty->thumbnail;

        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($way)
        );
        $this->assertTrue(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($thumbnail)
        );

        $destroyResponse = $this->deleteJson(
            route('jp_realestate.api.image_property.destroy', $imageProperty->id)
        );

        $destroyResponse->assertStatus(Response::HTTP_OK);
        $this->assertNull(ImageProperty::find($imageProperty->id));

        $this->assertFalse(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($way)
        );
        $this->assertFalse(
            Storage::disk(ConfigHelper::get('filesystem.disk'))->exists($thumbnail)
        );
    }

    /**
     * @test
     * @group image_property
     * @group image_property-store
     * @group image_property-output-format
     */
    public function storeRespectsOutputFormatConfigJpg()
    {
        config()->set('realestatelaravel.image_processing.output_format', 'jpg');

        $property = factory(Property::class)->create();
        $response = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('imovel.jpg', 400, 300)->size(100),
                ],
            ]
        );

        $response->assertStatus(Response::HTTP_CREATED);
        $imageProperty = ImageProperty::first();
        $this->assertStringEndsWith('.jpg', $imageProperty->way);
        $this->assertStringEndsWith('.jpg', $imageProperty->thumbnail);
    }

    /**
     * @test
     * @group image_property
     * @group image_property-store
     * @group image_property-output-format
     */
    public function storeRespectsOutputFormatConfigList()
    {
        config()->set('realestatelaravel.image_processing.output_format', 'webp,jpg,png');

        $property = factory(Property::class)->create();
        $response = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('imovel.jpg', 400, 300)->size(100),
                ],
            ]
        );

        $response->assertStatus(Response::HTTP_CREATED);
        $imageProperty = ImageProperty::first();
        $extension = pathinfo($imageProperty->way, PATHINFO_EXTENSION);
        $this->assertContains($extension, ['webp', 'jpg', 'png']);
        $this->assertStringEndsWith('.' . $extension, $imageProperty->thumbnail);
    }

    /**
     * @test
     * @group image_property
     * @group image_property-store
     * @group image_property-max-file-size
     */
    public function storeRespectsMaxFileSizeConfig()
    {
        config()->set('realestatelaravel.image_processing.output_format', 'jpg');
        config()->set('realestatelaravel.image_processing.main.max_file_size_kb', 50);
        config()->set('realestatelaravel.filesystem.entities.properties.optmize', true);

        $property = factory(Property::class)->create();
        $response = $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('grande.jpg', 2000, 1500)->size(500),
                ],
            ]
        );

        $response->assertStatus(Response::HTTP_CREATED);
        $imageProperty = ImageProperty::first();
        $content = Storage::disk(ConfigHelper::get('filesystem.disk'))->get($imageProperty->way);
        $sizeKb = mb_strlen($content) / 1024;
        $this->assertLessThanOrEqual(60, $sizeKb, 'Arquivo deve ficar abaixo de max_file_size_kb após redução de qualidade');
    }

    /**
     * @test
     * @group image_property
     * @group image_property-index
     */
    public function indexReturnsPropertyImages()
    {
        $property = factory(Property::class)->create();
        $this->post(
            route('jp_realestate.api.image_property.store'),
            [
                'property_id' => $property->id,
                'percentage_watermark' => 75,
                'images' => [
                    UploadedFile::fake()->image('imovel.jpg', 400, 300)->size(100),
                ],
            ]
        );

        $response = $this->getJson(
            route('jp_realestate.api.image_property.index') . '?property_id=' . $property->id
        );

        $response->assertStatus(Response::HTTP_OK);
        $response->assertJsonStructure([
            'data' => [
                [
                    'type', 'id',
                    'attributes' => ['way', 'thumbnail', 'alt'],
                ],
            ],
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake(ConfigHelper::get('filesystem.disk'));
    }
}
