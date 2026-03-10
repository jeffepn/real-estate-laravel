<?php

namespace Jeffpereira\RealEstate\Console\Commands;

use Illuminate\Console\Command;
use Jeffpereira\RealEstate\Utilities\Helpers\ConfigHelper;

class CheckWebp extends Command
{
    protected $signature = 'realestatelaravel:check-webp';

    protected $description = 'Verifica se o ambiente suporta WebP para processamento de imagens';

    public function handle(): int
    {
        $this->info('Diagnóstico WebP - realestatelaravel');
        $this->line('');

        $hasImageWebp = function_exists('imagewebp');
        $imagickWebp = $this->imagickSupportsWebp();
        $outputFormat = ConfigHelper::get('image_processing.output_format');
        $interventionDriver = config('image.driver', 'gd');

        $webpSupported = ($interventionDriver === 'gd' && $hasImageWebp)
            || ($interventionDriver === 'imagick' && $imagickWebp);

        $this->table(
            ['Item', 'Valor'],
            [
                ['Intervention Image driver', $interventionDriver],
                ['GD imagewebp() (PHP 5.5+/7+)', $hasImageWebp ? 'Sim' : 'Não'],
                ['Imagick com libwebp', $imagickWebp !== null ? ($imagickWebp ? 'Sim' : 'Não') : 'N/A'],
                ['RE_IMAGE_OUTPUT_FORMAT', $outputFormat ?: '(não definido = auto)'],
                ['Formato que será usado', $this->getExpectedFormat($webpSupported, $outputFormat)],
            ]
        );

        $this->line('');
        $this->line('Intervention Image: GD precisa de imagewebp(). Imagick precisa ser compilado com libwebp.');
        $this->line('');
        $this->comment('Atenção: este comando roda no PHP CLI. Os uploads usam o PHP do servidor web.');
        $this->comment('Se forem ambientes diferentes (ex.: CLI no Docker, web no host), o resultado pode divergir.');

        if (!$webpSupported) {
            $this->warn('WebP não disponível no driver atual. As imagens serão salvas em JPG.');
            if ($interventionDriver === 'imagick' && !$imagickWebp) {
                $this->line('Solução: use driver GD ou recompile Imagick com libwebp.');
            }
        }

        return 0;
    }

    private function imagickSupportsWebp(): ?bool
    {
        if (!extension_loaded('imagick')) {
            return null;
        }

        try {
            $formats = array_map('strtoupper', (array) \Imagick::queryFormats());

            return in_array('WEBP', $formats, true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function getExpectedFormat(bool $webpSupported, $outputFormat): string
    {
        $formats = $outputFormat
            ? array_map('trim', array_filter(explode(',', $outputFormat)))
            : ($webpSupported ? ['webp', 'jpg'] : ['jpg']);

        foreach ($formats as $format) {
            $format = mb_strtolower($format);
            if ($format === 'webp' && !$webpSupported) {
                continue;
            }
            if (in_array($format, ['webp', 'jpg', 'jpeg', 'png', 'gif'], true)) {
                return count($formats) > 1 ? "{$format} (primeiro suportado da lista)" : $format;
            }
        }

        return 'jpg (fallback)';
    }
}
