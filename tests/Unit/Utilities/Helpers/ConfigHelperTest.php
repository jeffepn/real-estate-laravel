<?php

namespace Jeffpereira\RealEstate\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Jeffpereira\RealEstate\Enum\DirectoryImagesEnum;
use Jeffpereira\RealEstate\Tests\TestCase;
use Jeffpereira\RealEstate\Utilities\Helpers\ConfigHelper;

class ConfigHelperTest extends TestCase
{
    use RefreshDatabase;

    public function testGetUseTemplate()
    {
        $this->assertEquals(true, ConfigHelper::get('use_template'));
    }

    public function testGetOptmizeProperties()
    {
        $directoryEnity = DirectoryImagesEnum::PROPERTY;
        $this->assertEquals(true, ConfigHelper::get("filesystem.entities.{$directoryEnity}.optmize"));
        $this->assertEquals($directoryEnity, ConfigHelper::get("filesystem.entities.{$directoryEnity}.path"));
    }

    public function testGetOptmizeProjects()
    {
        $directoryEnity = DirectoryImagesEnum::PROJECT;
        $this->assertEquals(true, ConfigHelper::get("filesystem.entities.{$directoryEnity}.optmize"));
        $this->assertEquals($directoryEnity, ConfigHelper::get("filesystem.entities.{$directoryEnity}.path"));
    }

    public function testGetImageProcessingMainConfig()
    {
        $this->assertEquals(1920, ConfigHelper::get('image_processing.main.max_width'));
        $this->assertEquals(82, ConfigHelper::get('image_processing.main.quality'));
        $this->assertEquals(400, ConfigHelper::get('image_processing.main.max_file_size_kb'));
    }

    public function testGetImageProcessingOutputFormat()
    {
        config()->set('realestatelaravel.image_processing.output_format', null);
        $this->assertNull(ConfigHelper::get('image_processing.output_format'));

        config()->set('realestatelaravel.image_processing.output_format', 'webp,jpg,png');
        $this->assertEquals('webp,jpg,png', ConfigHelper::get('image_processing.output_format'));

        config()->set('realestatelaravel.image_processing.output_format', 'jpg');
        $this->assertEquals('jpg', ConfigHelper::get('image_processing.output_format'));
    }

    public function testGetImageProcessingThumbnailConfig()
    {
        $this->assertEquals(600, ConfigHelper::get('image_processing.thumbnail.width'));
        $this->assertEquals(78, ConfigHelper::get('image_processing.thumbnail.quality'));
    }

    public function testGetImageProcessingWatermarkConfig()
    {
        $this->assertEquals(0.20, ConfigHelper::get('image_processing.watermark.proportion'));
        $this->assertEquals(100, ConfigHelper::get('image_processing.watermark.min_size'));
        $this->assertEquals(350, ConfigHelper::get('image_processing.watermark.max_size'));
        $this->assertEquals(0.75, ConfigHelper::get('image_processing.watermark.opacity'));
        $this->assertEquals('bottom-right', ConfigHelper::get('image_processing.watermark.position'));
    }
}
