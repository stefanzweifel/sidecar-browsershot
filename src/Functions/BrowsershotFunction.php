<?php

namespace Wnx\SidecarBrowsershot\Functions;

use Hammerstone\Sidecar\Architecture;
use Hammerstone\Sidecar\LambdaFunction;
use Hammerstone\Sidecar\Package;
use Hammerstone\Sidecar\WarmingConfig;
use Illuminate\Support\Str;
use RuntimeException;

class BrowsershotFunction extends LambdaFunction
{
    public function handler()
    {
        return 'browsershot.handle';
    }

    public function name()
    {
        return 'browsershot';
    }

    public function package()
    {
        return Package::make()
            ->includeStrings([
                'browser.cjs' => $this->modifiedBrowserJs(),
            ])
            ->includeExactly([
                __DIR__.'/../../resources/lambda/browsershot.js' => 'browsershot.js',
            ])
            ->includeExactly($this->customFonts());
    }

    protected function customFonts(): array
    {
        $fonts = collect();
        $fontDirectory = Str::finish(config('sidecar-browsershot.fonts'), DIRECTORY_SEPARATOR);

        // Check if the custom fonts folder exists.
        if (file_exists($fontDirectory)) {
            // Loop through all files in the custom fonts folder.
            $fontFiles = scandir($fontDirectory);

            foreach ($fontFiles as $file) {
                if (is_file($fontDirectory.$file)) {
                    $fonts->prepend("fonts/$file", $fontDirectory.$file);
                }
            }
        }

        // By default, we include the NotoColorEmoji font.
        $fonts->prepend('fonts/NotoColorEmoji.ttf', __DIR__.'/../../resources/lambda/fonts/NotoColorEmoji.ttf');

        // Ensure that we only have unique font values.
        return $fonts->unique()->toArray();
    }

    /**
     * We get puppeteer out of the layer, which Spatie doesn't allow
     * for. We'll just overwrite their browser.cjs to add it.
     *
     * @return string
     */
    protected function modifiedBrowserJs()
    {
        if (app()->environment('testing')) {
            /** @var string $browser */
            $browser = file_get_contents('vendor/spatie/browsershot/bin/browser.cjs');
        } else {
            /** @var string $browser */
            $browser = file_get_contents(base_path('vendor/spatie/browsershot/bin/browser.cjs'));
        }

        // Load puppeteer-core instead of puppeteer. Covers require('puppeteer')
        // and require.resolve('puppeteer') used by Browsershot's loadPuppeteer().
        return preg_replace(
            '/require(\.resolve)?\(([\'"])puppeteer\2\)/',
            'require$1($2puppeteer-core$2)',
            $browser
        );
    }

    /**
     * {@inheritDoc}
     */
    public function runtime()
    {
        return 'nodejs24.x';
    }

    /**
     * {@inheritDoc}
     */
    public function memory()
    {
        return config('sidecar-browsershot.memory');
    }

    /**
     * {@inheritDoc}
     */
    public function storage()
    {
        // Defaults to the main sidecar config value if the sidecar-browsershot config hasn't been updated to include this new key.
        return config('sidecar-browsershot.storage', parent::storage());
    }

    /**
     * {@inheritDoc}
     */
    public function timeout()
    {
        // Defaults to the main sidecar config value if the sidecar-browsershot config hasn't been updated to include this new key.
        return config('sidecar-browsershot.timeout', parent::timeout());
    }

    /**
     * {@inheritDoc}
     */
    public function architecture()
    {
        return Architecture::X86_64;
    }

    /**
     * {@inheritDoc}
     */
    public function warmingConfig()
    {
        return WarmingConfig::instances(config('sidecar-browsershot.warming'));
    }

    public function layers()
    {
        if ($layers = config('sidecar-browsershot.layers')) {
            return $layers;
        }

        $region = config('sidecar.aws_region');

        $sidecarBrowsershotLayerVersion = $this->layerVersion('sidecar-browsershot-layer', $region);
        $chromeAwsLambdaVersion = $this->layerVersion('chrome-aws-lambda', $region);

        // Add Layers that each contain `puppeteer-core` and `@sparticuz/chromium`
        // https://github.com/stefanzweifel/sidecar-browsershot-layer
        // https://github.com/shelfio/chrome-aws-lambda-layer
        return [
            "arn:aws:lambda:{$region}:821527532446:layer:sidecar-browsershot-layer:{$sidecarBrowsershotLayerVersion}",
            "arn:aws:lambda:{$region}:764866452798:layer:chrome-aws-lambda:{$chromeAwsLambdaVersion}",
        ];
    }

    /**
     * Layer versions differ per region. They are listed in resources/layers.json.
     */
    protected function layerVersion(string $layer, ?string $region): int
    {
        $versions = json_decode(
            file_get_contents(__DIR__.'/../../resources/layers.json'),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        if (! isset($versions[$layer][$region])) {
            throw new RuntimeException(
                "The {$layer} layer is not available in region \"{$region}\". "
                .'Set your own layer ARNs in the "layers" option of config/sidecar-browsershot.php.'
            );
        }

        return $versions[$layer][$region];
    }
}
