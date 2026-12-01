<?php

use Wnx\SidecarBrowsershot\Functions\BrowsershotFunction;

it('builds the layer ARNs from resources/layers.json', function (string $region) {
    config()->set('sidecar.aws_region', $region);
    config()->set('sidecar-browsershot.layers', []);

    $versions = json_decode(file_get_contents(__DIR__.'/../resources/layers.json'), true, flags: JSON_THROW_ON_ERROR);

    expect((new BrowsershotFunction)->layers())->toBe([
        "arn:aws:lambda:{$region}:821527532446:layer:sidecar-browsershot-layer:{$versions['sidecar-browsershot-layer'][$region]}",
        "arn:aws:lambda:{$region}:764866452798:layer:chrome-aws-lambda:{$versions['chrome-aws-lambda'][$region]}",
    ]);
})->with(['us-east-1', 'eu-central-1', 'ap-northeast-2']);

it('lists a version of both layers for the same regions', function () {
    $versions = json_decode(file_get_contents(__DIR__.'/../resources/layers.json'), true, flags: JSON_THROW_ON_ERROR);

    expect($versions)->toHaveKeys(['sidecar-browsershot-layer', 'chrome-aws-lambda'])
        ->and(array_keys($versions['chrome-aws-lambda']))->toEqualCanonicalizing(array_keys($versions['sidecar-browsershot-layer']));

    foreach ($versions as $layerVersions) {
        expect($layerVersions)->each->toBeInt()->toBeGreaterThan(0);
    }
});

it('throws for a region without published layers', function () {
    config()->set('sidecar.aws_region', 'me-south-1');
    config()->set('sidecar-browsershot.layers', []);

    (new BrowsershotFunction)->layers();
})->throws(RuntimeException::class, 'The sidecar-browsershot-layer layer is not available in region "me-south-1".');

it('uses the configured layers instead of the published ones', function () {
    config()->set('sidecar.aws_region', 'me-south-1');
    config()->set('sidecar-browsershot.layers', ['arn:aws:lambda:me-south-1:123456789012:layer:custom:1']);

    expect((new BrowsershotFunction)->layers())->toBe(['arn:aws:lambda:me-south-1:123456789012:layer:custom:1']);
});

function modifiedBrowserJs(): string
{
    $method = new ReflectionMethod(BrowsershotFunction::class, 'modifiedBrowserJs');

    return $method->invoke(new BrowsershotFunction);
}

it('loads puppeteer-core instead of puppeteer in browser.cjs', function () {
    $browser = modifiedBrowserJs();

    expect($browser)
        ->not->toMatch('/require(\.resolve)?\([\'"]puppeteer[\'"]\)/')
        ->toContain("require('puppeteer-core')");
});
