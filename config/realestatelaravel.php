<?php

/**
 * We strongly advise using ​​environment variables, since when the package install
 *  command is executed, this file will be overwritten
 */
return [
    /**
     *  Defines whether to use the package `template`
     *  -   When set to false, you will need to define a `template` and
     *      section_content for the content.
     */
    'use_template' => env('RE_USE_TEMPLATE', true),
    /**
     *  The name of the `template` to custom template
     */
    'template' => env('RE_TEMPLATE'),
    /**
     *  Template content section name
     */
    'section_content' => env('RE_SECTION_CONTENT', 'content'),
    /**
     *  Define middlewares of routes web and routes api
     */
    'middleware' => [
        'web' => explode(',', env('RE_MIDDLEWARES_WEB', 'web')),
        'api' => explode(',', env('RE_MIDDLEWARES_API', 'api')),
    ],
    /**
     *  Defines the disk used and the `paths` to save the entity files
     */
    'filesystem' => [
        'disk' => env('RE_DISK', 'public'),
        'entities' => [
            'properties' => [
                'path' => env('RE_PATH_PROPERTY', 'properties'),
                'optmize' => env('RE_OPTMIZE_PROPERTY', true),
            ],
            'projects' => [
                'path' => env('RE_PATH_PROJECT', 'projects'),
                'optmize' => env('RE_OPTMIZE_PROJECT', true),
            ],
        ],
        'max_upload_size' => env('RE_MAX_UPLOAD_SIZE', '10240'),
    ],
    /**
     *  Image processing configuration (main image, thumbnail, watermark)
     *  output_format: lista separada por vírgula, preferência da esquerda para direita.
     *  Ex: webp,jpg,png - tenta webp, se não suportado pula para jpg, depois png.
     *  null = auto (webp,jpg se webp disponível, senão jpg)
     */
    'image_processing' => [
        'output_format' => env('RE_IMAGE_OUTPUT_FORMAT'),
        'main' => [
            'max_width' => env('RE_IMAGE_MAIN_MAX_WIDTH', 1920),
            'quality' => env('RE_IMAGE_MAIN_QUALITY', 82),
            'max_file_size_kb' => env('RE_IMAGE_MAIN_MAX_FILE_SIZE_KB', 400), // 0 = desativado. Reduz qualidade até ficar abaixo (jpeg/webp)
        ],
        'thumbnail' => [
            'width' => env('RE_IMAGE_THUMBNAIL_WIDTH', 600),
            'quality' => env('RE_IMAGE_THUMBNAIL_QUALITY', 78),
        ],
        'watermark' => [
            'proportion' => env('RE_IMAGE_WATERMARK_PROPORTION', 0.20),
            'min_size' => env('RE_IMAGE_WATERMARK_MIN_SIZE', 100),
            'max_size' => env('RE_IMAGE_WATERMARK_MAX_SIZE', 350),
            'opacity' => env('RE_IMAGE_WATERMARK_OPACITY', 0.75),
            'position' => env('RE_IMAGE_WATERMARK_POSITION', 'bottom-right'),
            'margin_x' => env('RE_IMAGE_WATERMARK_MARGIN_X', 50),
            'margin_y' => env('RE_IMAGE_WATERMARK_MARGIN_Y', 50),
        ],
    ],
    /**
     *  When `use_template` is true, it may be necessary to have a url to go
     *  back to a different admin area, this url will be added to the `General Panel` menu item
     */
    'url_home' => env('RE_URL_HOME', null),
];
