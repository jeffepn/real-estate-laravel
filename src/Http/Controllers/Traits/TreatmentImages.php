<?php

namespace Jeffpereira\RealEstate\Http\Controllers\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Exception\NotSupportedException;
use Intervention\Image\Facades\Image;
use Intervention\Image\Image as InterventionImage;
use Jeffpereira\RealEstate\Enum\AppSettingsEnum;
use Jeffpereira\RealEstate\Models\AppSettings;
use Jeffpereira\RealEstate\Utilities\Helpers\ConfigHelper;

trait TreatmentImages
{
    private function storageImage(
        string $entity,
        UploadedFile $image,
        string $altImage,
        ?bool $useWatterMark = false,
        ?string $watermarkPosition = null
    ): array {
        $optmize = ConfigHelper::get("filesystem.entities.{$entity}.optmize");
        $path = ConfigHelper::get("filesystem.entities.{$entity}.path");
        $disk = ConfigHelper::get('filesystem.disk');
        $maxWidth = ConfigHelper::get('image_processing.main.max_width');
        $quality = $optmize
            ? ConfigHelper::get('image_processing.main.quality')
            : 100;
        $extension = $this->getSupportedImageExtension();

        $img = Image::make($image);
        $img->orientate();

        if ($optmize) {
            $img->resize($maxWidth, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        $imgThumbnail = clone $img;

        if ($useWatterMark) {
            $position = $watermarkPosition ?? ConfigHelper::get('image_processing.watermark.position');
            $img = $this->insertWatterMark($entity, $img, $position);
        }

        $nameImage = Str::slug($altImage) . '-' . Str::uuid();
        $completNameImage = $this->saveImage($img, $disk, "{$path}/{$nameImage}", $extension, $quality);

        $thumbnailWidth = ConfigHelper::get('image_processing.thumbnail.width');
        $thumbnailQuality = $optmize
            ? ConfigHelper::get('image_processing.thumbnail.quality')
            : 100;
        $wayThumbnail = $this->createThumbnail(
            $imgThumbnail,
            $thumbnailWidth,
            $entity,
            "{$nameImage}-small.{$extension}",
            $thumbnailQuality,
            $extension
        );

        return [
            'way' => $completNameImage,
            'thumbnail' => $wayThumbnail,
        ];
    }

    private function insertWatterMark(string $entity, InterventionImage $img, string $watermarkPosition = 'bottom-right'): InterventionImage
    {
        $appSetting = AppSettings::whereName(AppSettingsEnum::translateEntity($entity))
            ->first();

        if (!$appSetting) {
            return $img;
        }

        $marginX = ConfigHelper::get('image_processing.watermark.margin_x') ?? 50;
        $marginY = ConfigHelper::get('image_processing.watermark.margin_y') ?? 50;

        return $img->insert(
            $this->formatImageInserWatterMark($appSetting, $img),
            $watermarkPosition,
            (int) $marginX,
            (int) $marginY
        );
    }

    private function formatImageInserWatterMark(AppSettings $appSetting, InterventionImage $targetImage): InterventionImage
    {
        $proportion = ConfigHelper::get('image_processing.watermark.proportion');
        $minSize = ConfigHelper::get('image_processing.watermark.min_size');
        $maxSize = ConfigHelper::get('image_processing.watermark.max_size');
        $opacity = ConfigHelper::get('image_processing.watermark.opacity');

        $smallestDimension = min($targetImage->width(), $targetImage->height());
        $watermarkSize = (int) ($smallestDimension * $proportion);
        $watermarkSize = max($minSize, min($maxSize, $watermarkSize));

        $img = Image::make(
            Storage::disk(ConfigHelper::get('filesystem.disk'))
                ->get($appSetting->value['image'])
        );
        $img->resize($watermarkSize, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        if ($opacity !== null && $opacity < 1) {
            $opacityPercent = (int) round((float) $opacity * 100);
            $opacityPercent = max(1, min(100, $opacityPercent));
            $img->opacity($opacityPercent);
        }

        return $img;
    }

    private function createThumbnail(InterventionImage $image, int $width, string $entity, string $nameImage, int $quality, ?string $extensionHint = null): string
    {
        $image->resize($width, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $path = ConfigHelper::get("filesystem.entities.{$entity}.path");
        $disk = ConfigHelper::get('filesystem.disk');
        $extension = pathinfo($nameImage, PATHINFO_EXTENSION) ?: ($extensionHint ?? $this->getSupportedImageExtension());
        $baseName = pathinfo($nameImage, PATHINFO_FILENAME);

        return $this->saveImage($image, $disk, "{$path}/thumbnail/{$baseName}", $extension, $quality);
    }

    /**
     * Encode e grava imagem via Storage (funciona para disco local e cloud).
     * Reduz qualidade até o arquivo ficar abaixo de max_file_size_kb (quando configurado).
     * Fallback para próximo formato quando não suportado.
     */
    private function saveImage(InterventionImage $image, string $disk, string $pathWithoutExt, string $extension, int $quality): string
    {
        try {
            $encoded = $this->encodeWithMaxFileSize($image, $extension, $quality);
            $path = "{$pathWithoutExt}.{$extension}";
            Storage::disk($disk)->put($path, $encoded);

            return $path;
        } catch (NotSupportedException $e) {
            $fallback = $this->getSupportedImageExtension($extension);
            if ($fallback === $extension) {
                throw $e;
            }
            Log::warning('realestatelaravel: formato não suportado, usando fallback', [
                'formato' => $extension,
                'fallback' => $fallback,
                'exception' => $e->getMessage(),
            ]);

            return $this->saveImage($image, $disk, $pathWithoutExt, $fallback, $quality);
        }
    }

    /**
     * Encode a imagem, reduzindo qualidade até ficar abaixo de max_file_size_kb.
     * Aplica apenas a formatos com compressão por qualidade (jpeg, webp).
     */
    private function encodeWithMaxFileSize(InterventionImage $image, string $extension, int $quality): string
    {
        $maxSizeKb = (int) ConfigHelper::get('image_processing.main.max_file_size_kb');
        $maxSizeBytes = $maxSizeKb > 0 ? $maxSizeKb * 1024 : 0;
        $usesQuality = in_array($extension, ['jpg', 'jpeg', 'webp'], true);

        if (!$usesQuality || $maxSizeBytes <= 0) {
            $image->encode($extension, $quality);

            return $image->getEncoded();
        }

        $currentQuality = $quality;
        $minQuality = 10;

        do {
            $image->encode($extension, $currentQuality);
            $encoded = $image->getEncoded();
            if (mb_strlen($encoded) <= $maxSizeBytes) {
                return $encoded;
            }
            $currentQuality = max($minQuality, $currentQuality - 10);
        } while ($currentQuality >= $minQuality);

        return $encoded;
    }

    /**
     * Retorna a extensão de imagem a usar. Preferência da esquerda para direita.
     * Formatos sem suporte (ex.: webp) são pulados.
     *
     * @param string|null $exclude Formato a ignorar (ex.: quando encode falhou)
     */
    private function getSupportedImageExtension(?string $exclude = null): string
    {
        $config = ConfigHelper::get('image_processing.output_format');
        $formats = $config
            ? array_map('trim', array_filter(explode(',', $config)))
            : ($this->driverSupportsWebp() ? ['webp', 'jpg'] : ['jpg']);

        foreach ($formats as $format) {
            $format = mb_strtolower($format);
            if ($format === $exclude) {
                continue;
            }
            if ($this->formatIsSupported($format)) {
                return $format;
            }
        }

        return 'jpg';
    }

    private function formatIsSupported(string $format): bool
    {
        if ($format === 'webp') {
            return $this->driverSupportsWebp();
        }

        return in_array($format, ['jpg', 'jpeg', 'png', 'gif'], true);
    }

    /**
     * Verifica se o driver atual do Intervention Image suporta WebP.
     * GD: imagewebp(). Imagick: compilado com libwebp.
     */
    private function driverSupportsWebp(): bool
    {
        $driver = config('image.driver', 'gd');

        if ($driver === 'gd') {
            return function_exists('imagewebp');
        }

        if ($driver === 'imagick' && extension_loaded('imagick')) {
            try {
                $formats = array_map('strtoupper', (array) \Imagick::queryFormats());

                return in_array('WEBP', $formats, true);
            } catch (\Throwable $e) {
                return false;
            }
        }

        return false;
    }
}
