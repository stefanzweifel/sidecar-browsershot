# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [Unreleased](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.2.4...HEAD)

## [v3.2.4](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.2.3...v3.2.4) - 2026-11-30

### Fixed

- Remove Chromium crash dumps from Lambda /tmp ([#174](https://github.com/stefanzweifel/sidecar-browsershot/pull/174))

## [v3.2.3](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.2.2...v3.2.3) - 2026-11-17

### Fixed

- Clean Lambda temporary files after failed renders ([#172](https://github.com/stefanzweifel/sidecar-browsershot/pull/172))

## [v3.2.2](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.2.1...v3.2.2) - 2026-11-10

### Changed

- Update Chromium layer to 117 and support its ESM-only module ([#171](https://github.com/stefanzweifel/sidecar-browsershot/pull/171))

## [v3.2.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.2.0...v3.2.1) - 2026-10-29

### Fixed

- Load puppeteer-core in browser.cjs with browsershot 5.4.1+ ([#170](https://github.com/stefanzweifel/sidecar-browsershot/pull/170))

## [v3.2.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.1.2...v3.2.0) - 2026-10-24

### Added

- Add Support for PHP 8.6 ([#166](https://github.com/stefanzweifel/sidecar-browsershot/pull/166))

### Fixed

- Make temporary html cleanup test independent of Browsershot internals ([#167](https://github.com/stefanzweifel/sidecar-browsershot/pull/167))

## [v3.1.2](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.1.1...v3.1.2) - 2026-10-15

### Changed

- Upgrade sidecar-browsershot-layer to Puppeteer v25.14.0 ([#165](https://github.com/stefanzweifel/sidecar-browsershot/pull/165))

## [v3.1.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.1.0...v3.1.1) - 2026-07-29

### Fixed

- Fix: Call cleanupTemporaryHtmlFile() in saveToS3() ([#164](https://github.com/stefanzweifel/sidecar-browsershot/pull/164))

## [v3.1.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v3.0.0...v3.1.0) - 2026-05-07

### Changed

- Run on Node 24 ([#161](https://github.com/stefanzweifel/sidecar-browsershot/pull/161))

### Fixed

- Update to the latest sidecar-browsershot-layer to fix NPM security vulnerabilities ([#162](https://github.com/stefanzweifel/sidecar-browsershot/pull/162))

## [v3.0.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.9.0...v3.0.0) - 2026-04-17

### Changed

- Upgrade Chromium Layer to use Chromium v147 [#159](https://github.com/stefanzweifel/sidecar-browsershot/pull/159)

### Fixed

- Upgrade browsershot-layer to fix https://github.com/patrickjuchli/basic-ftp/security/advisories/GHSA-rp42-5vxx-qpwr [#158](https://github.com/stefanzweifel/sidecar-browsershot/pull/158)

### Removed

- (Breaking) Drop unsupported `chromium.font()` call ([#156](https://github.com/stefanzweifel/sidecar-browsershot/pull/156))

Breaking change as you as a consumer of the package can override the Chromium layer used in this package. If you've overriden [chrome-aws-lambda-layer](https://github.com/shelfio/chrome-aws-lambda-layer) in the sidecar-browsershot configuration, please note that the package no longer calls `chromium.font()` internally.
The package continues to automatically load custom fonts from `resources/sidecar-browsershot/fonts`. (See [README](https://github.com/stefanzweifel/sidecar-browsershot?tab=readme-ov-file#register-custom-fonts))

## [v2.9.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.8.0...v2.9.0) - 2026-03-13

### Added

- Add Support for Laravel 13 ([#152](https://github.com/stefanzweifel/sidecar-browsershot/pull/152))

## [v2.8.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.7.1...v2.8.0) - 2026-03-07

### Added

- Upgrade sidecar-browsershot-layer and use Puppeteer v24 ([#153](https://github.com/stefanzweifel/sidecar-browsershot/pull/153))
- Add Support for PHP 8.5 ([#149](https://github.com/stefanzweifel/sidecar-browsershot/pull/149))

### Changed

- Drop Support for Browsershot v4 ([#150](https://github.com/stefanzweifel/sidecar-browsershot/pull/150))

## [v2.7.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.7.0...v2.7.1) - 2026-03-07

### Added

- Upgrade sidecar-browsershot-layer and use Puppeteer v24 ([#153](https://github.com/stefanzweifel/sidecar-browsershot/pull/153))
- Add Support for PHP 8.5 ([#149](https://github.com/stefanzweifel/sidecar-browsershot/pull/149))

### Changed

- Drop Support for Browsershot v4 ([#150](https://github.com/stefanzweifel/sidecar-browsershot/pull/150))

## [v2.7.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.6.1...v2.7.0) - 2025-11-22

### Added

- Add Supoprt for Node 22 and Upgrade Chrome Layer ([#147](https://github.com/stefanzweifel/sidecar-browsershot/pull/147))

## [v2.6.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.6.0...v2.6.1) - 2025-09-23

### Changed

- Drop Support for older PHP and Laravel Versions ([#145](https://github.com/stefanzweifel/sidecar-browsershot/pull/145))

## [v2.6.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.5.1...v2.6.0) - 2025-05-08

### Added

- Add Support for Laravel 12 ([#139](https://github.com/stefanzweifel/sidecar-browsershot/pull/139))

## [v2.5.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.5.0...v2.5.1) - 2025-03-23

### Changed

- Update Chrome versions ([#140](https://github.com/stefanzweifel/sidecar-browsershot/pull/140))

## [v2.5.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.4.0...v2.5.0) - 2024-12-05

### Added

- Add support for spatie/browsershot v5 ([#137](https://github.com/stefanzweifel/sidecar-browsershot/pull/137))

## [v2.4.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.3.3...v2.4.0) - 2024-11-13

### Added

- Add Support for PHP 8.4 ([#136](https://github.com/stefanzweifel/sidecar-browsershot/pull/136))

## [v2.3.3](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.3.2...v2.3.3) - 2024-05-16

### Fixed

- Fix downstream breaking change in throw() method by passing default value [a682b2](https://github.com/stefanzweifel/sidecar-browsershot/commit/a682b2d6cc5dfc47bc9e26526417a3f233f9b0e4)

## [v2.3.2](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.3.1...v2.3.2) - 2024-05-16

### Changed

- Bump up hammerstone/sidecar version ([#132](https://github.com/stefanzweifel/sidecar-browsershot/pull/132))

## [v2.3.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.3.0...v2.3.1) - 2024-03-21

### Fixed

- Fix support for Laravel 11 ([#120](https://github.com/stefanzweifel/sidecar-browsershot/pull/120))

## [v2.3.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.2.0...v2.3.0) - 2024-03-21

### Added

- Add Support for Laravel 11 ([#111](https://github.com/stefanzweifel/sidecar-browsershot/pull/111))

## [v2.2.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.1.0...v2.2.0) - 2024-02-20

### Added

- Switch to Node 20 Runtime ([#115](https://github.com/stefanzweifel/sidecar-browsershot/pull/115))

## [v2.1.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v2.0.0...v2.1.0) - 2024-02-17

### Changed

- Update used AWS Lambda Layers to use puppeteer-core v22 and Chromium v121.0.0 ([#113](https://github.com/stefanzweifel/sidecar-browsershot/pull/113))

## [v2.0.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.13.1...v2.0.0) - 2023-12-30

Maintenance release to support `spatie/browsershot` v4. Besides renaming a configuration key, there are no breaking changes. If you do image manipulations you now need to install `spatie/image` separately.

We also dropped support for older PHP and Laravel versions to make maintenance easier.

See our [upgrade guide](https://github.com/stefanzweifel/sidecar-browsershot/blob/5d3d8be55400ba461f7ff369e3a653d81ea6e3c3/UPGRADING.md#from-v1-to-v2) for details.

### Changed

- [BREAKING] Rename `sidecar-browsershot.layer`-config to `sidecar-browsershot.layers`-config ([#103](https://github.com/stefanzweifel/sidecar-browsershot/pull/103))
- Support Browsershot v4 ([#107](https://github.com/stefanzweifel/sidecar-browsershot/pull/107))
- Improve Reference Test to use Pixelmatch ([#108](https://github.com/stefanzweifel/sidecar-browsershot/pull/108))

### Removed

- Drop Support for PHP 8.0 and PHP 8.1 and Laravel 8 and Laravel 9 ([#106](https://github.com/stefanzweifel/sidecar-browsershot/pull/106))

## [v1.13.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.13.0...v1.13.1) - 2023-12-16

### Fixed

- Add internal support for Chromium Result ([#105](https://github.com/stefanzweifel/sidecar-browsershot/pull/105))

## [v1.13.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.12.0...v1.13.0) - 2023-11-06

### Added

- Add support for adding custom fonts to Chromium ([#101](https://github.com/stefanzweifel/sidecar-browsershot/pull/101))

## [v1.12.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.11.1...v1.12.0) - 2023-10-16

### Added

- Add Support for PHP 8.3 ([#98](https://github.com/stefanzweifel/sidecar-browsershot/pull/98))

## [v1.11.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.11.0...v1.11.1) - 2023-10-11

### Fixed

- Read the content of a file in s3 into a string ([#93](https://github.com/stefanzweifel/sidecar-browsershot/pull/93))

## [v1.11.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.10.0...v1.11.0) - 2023-10-09

### Added

- Add `sidecar-browsershot.timeout` a config to allow the overriding of default timeout value ([#90](https://github.com/stefanzweifel/sidecar-browsershot/pull/90))

## [v1.10.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.9.1...v1.10.0) - 2023-09-20

### Added

- Update to Node 18 Runtime and update used Chromium Version ([#85](https://github.com/stefanzweifel/sidecar-browsershot/pull/85))

### Changed

- Bump actions/checkout from 3 to 4 ([#84](https://github.com/stefanzweifel/sidecar-browsershot/pull/84))
- Fix GitHub Actions badges in `README.md` ([#82](https://github.com/stefanzweifel/sidecar-browsershot/pull/82))

## [v1.9.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.9.0...v1.9.1) - 2023-07-05

### Changed

- Raise minumum required spatie/browsershot version to v3.57.8.

### Fixed

- Fix for renamed browser.js file in browsershot 3.57.8 ([#78](https://github.com/stefanzweifel/sidecar-browsershot/pull/78))

## [v1.9.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.8.1...v1.9.0) - 2023-05-13

### Added

- Add Support for Image Manipulations when using `saveToS3` ([#71](https://github.com/stefanzweifel/sidecar-browsershot/pull/71))

## [v1.8.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.8.0...v1.8.1) - 2023-05-01

### Fixed

- Only support x86_64 architecture ([#68](https://github.com/stefanzweifel/sidecar-browsershot/pull/68))

## [v1.8.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.7.0...v1.8.0) - 2023-04-28

### Added

- Added storage config setting ([#64](https://github.com/stefanzweifel/sidecar-browsershot/pull/64))

### Changed

- Upgrade to use Pest v2 ([#62](https://github.com/stefanzweifel/sidecar-browsershot/pull/62))

## [v1.7.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.6.4...v1.7.0) - 2023-03-29

### Added

- Add `readHtmlFromS3()`-method  ([#60](https://github.com/stefanzweifel/sidecar-browsershot/pull/60))

## [v1.6.4](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.6.3...v1.6.4) - 2023-03-02

### Changed

- Add Support for Sidecar v0.4.0 ([#58](https://github.com/stefanzweifel/sidecar-browsershot/pull/58))

## [v1.6.3](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.6.2...v1.6.3) - 2023-02-27

### Changed

- Cleanup puppeteer_dev_chrome_profile folders in tmp after running Puppeteer  ([#54](https://github.com/stefanzweifel/sidecar-browsershot/pull/54))

### Fixed

- Store Emoji Font in package ([#56](https://github.com/stefanzweifel/sidecar-browsershot/pull/56))

## [v1.6.2](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.6.1...v1.6.2) - 2023-02-22

### Changed

- Include emoji font in lambda bundle ([#51](https://github.com/stefanzweifel/sidecar-browsershot/pull/51))

## [v1.6.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.6.0...v1.6.1) - 2023-02-14

### Fixed

- Use sidecar.aws_region value in saveToS3 method ([#48](https://github.com/stefanzweifel/sidecar-browsershot/pull/48))

## [v1.6.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.5.0...v1.6.0) - 2023-02-04

### Added

- Add Support for Laravel 10 ([#45](https://github.com/stefanzweifel/sidecar-browsershot/pull/45))

## [v1.5.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.4.1...v1.5.0) - 2022-12-28

### Added

- Load Emoji Font to support Emoji Characters ([#42](https://github.com/stefanzweifel/sidecar-browsershot/pull/42))

## [v1.4.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.4.0...v1.4.1) - 2022-11-25

### Fixed

- Trim base64 PDF Response by overriding base64pdf method ([#38](https://github.com/stefanzweifel/sidecar-browsershot/pull/38))

## [v1.4.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.3.0...v1.4.0) - 2022-11-06

### Added

- Add PHP 8.2 Support ([#35](https://github.com/stefanzweifel/sidecar-browsershot/pull/35))

### Fixed

- Fix Typo in browsershot.js ([#31](https://github.com/stefanzweifel/sidecar-browsershot/pull/31))

## [v1.3.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.2.1...v1.3.0) - 2022-08-15

### Changed

- Update to Chrome Layer v31 (Supports Node.js 16. Uses Chromium v103) ([#27](https://github.com/stefanzweifel/sidecar-browsershot/pull/27))
- Use GitHub Actions max-parallel setting to run tests ([#29](https://github.com/stefanzweifel/sidecar-browsershot/pull/29))

## [v1.2.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.2.0...v1.2.1) - 2022-07-15

### Fixed

- Return Etag value from saveToS3 method ([#24](https://github.com/stefanzweifel/sidecar-browsershot/pull/24))

## [v1.2.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.1.0...v1.2.0) - 2022-07-10

### Added

- Add ability to save files directly to S3 ([#14](https://github.com/stefanzweifel/sidecar-browsershot/pull/14), [#21](https://github.com/stefanzweifel/sidecar-browsershot/pull/21)),

## [v1.1.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.0.1...v1.1.0) - 2022-05-29

### Added

- Add `sidecar-browsershot` config ([#18](https://github.com/stefanzweifel/sidecar-browsershot/pull/18))
- Add support for Warming ([#18](https://github.com/stefanzweifel/sidecar-browsershot/pull/18))

## [v1.0.1](https://github.com/stefanzweifel/sidecar-browsershot/compare/v1.0.0...v1.0.1) - 2022-04-02

## Fixed

- Browsershot 3.52.4 comptability ([#12](https://github.com/stefanzweifel/sidecar-browsershot/pull/12))

## [v1.0.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v0.2.0...v1.0.0) - 2022-03-06

## Changed

- Official Support for Laravel 9 ([#7](https://github.com/stefanzweifel/sidecar-browsershot/pull/7))

## [v0.2.0](https://github.com/stefanzweifel/sidecar-browsershot/compare/v0.1.0...v0.2.0) - 2022-03-03

## Changed

- Increase maxBuffer to 100 MB ([#8](https://github.com/stefanzweifel/sidecar-browsershot/pull/8))

## Fixed

- Fix Typo in README ([#4](https://github.com/stefanzweifel/sidecar-browsershot/pull/4))

## v0.1.0 - 2022-02-13

- Initial release
