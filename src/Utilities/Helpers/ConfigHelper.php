<?php

namespace Jeffpereira\RealEstate\Utilities\Helpers;

use Illuminate\Support\Arr;
use Jeffpereira\RealEstate\Enum\DirectoryImagesEnum;

class ConfigHelper
{
    public const DEFAULT_CONFIGS = [
        'use_template' => true,
        'template' => null,
        'section_content' => 'content',
        'middleware.web' => 'web',
        'middleware.api' => 'api',
        'filesystem.disk' => 'public',
        'filesystem.entities.properties.path' => DirectoryImagesEnum::PROPERTY,
        'filesystem.entities.properties.optmize' => true,
        'filesystem.entities.projects.path' => DirectoryImagesEnum::PROJECT,
        'filesystem.entities.projects.optmize' => true,
        'url_home' => null,
        'image_processing.output_format' => null,
        'image_processing.main.max_width' => 1920,
        'image_processing.main.quality' => 82,
        'image_processing.main.max_file_size_kb' => 400,
        'image_processing.thumbnail.width' => 600,
        'image_processing.thumbnail.quality' => 78,
        'image_processing.watermark.proportion' => 0.20,
        'image_processing.watermark.min_size' => 100,
        'image_processing.watermark.max_size' => 350,
        'image_processing.watermark.opacity' => 0.75,
        'image_processing.watermark.position' => 'bottom-right',
        'image_processing.watermark.margin_x' => 15,
        'image_processing.watermark.margin_y' => 15,
    ];

    /**
     * Get config laravelrealestate to dot anotation
     * Example:
     *
     * @param string $config
     * @return mixed
     */
    public static function get(string $config)
    {
        $configRealEstate = config('realestatelaravel');

        return Arr::get(
            $configRealEstate,
            $config,
            Arr::get(self::DEFAULT_CONFIGS, $config)
        );
    }
}
