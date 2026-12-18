# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2026.12.3] - 2026-12

### Fixed

- Die Paketprüfung meldete gelegentlich fälschlich fehlende Dateien.
- Der Ordner im Release-ZIP heißt wie das Repository.

## [2026.12.2] - 2026-12

### Changed

- Der Ordner im Release-ZIP ist kleingeschrieben, passend zu vorhandenen Installationen.

## [2026.12.1] - 2026-12

### Changed
- Die Liste der zuletzt angesehenen Produkte wird nicht mehr serverseitig in die gecachte Seite gerendert, sondern vom Browser über die Route `/wsc/recently-viewed/list` nachgeladen. Vorher sah bei aktivem HTTP-Cache jeder Besucher die Liste des ersten Besuchers.
- Produktaufrufe werden per JavaScript im Cookie `wsc-recently-viewed` gemerkt und damit auch bei gecachten Produktseiten erfasst.
- Die Cookie-Laufzeit ist jetzt eine Plugin-Einstellung (Standard 30 Tage) statt einer Einstellung am CMS-Element.
- Eigener Selektor `data-wsc-recently-viewed-slider`, damit der Slider des Shopware-Kerns nicht mehr auf das Element reagiert.

### Removed
- Session-Speicherung, `ProductPageSubscriber` und `CookieResponseSubscriber` (serverseitiges Setzen des Cookies).
- Element-Einstellungen „Cookie aktivieren“ und „Cookie-Laufzeit“.

### Fixed
- Administration: Das CMS-Element wurde nie geladen (Admin-Code lag nicht in `src/`); Storefront-Build brach durch SCSS-Import ab.

## [0.9.0] - 2026-01-03

### Added
- Initial release of WSC Recently Viewed Products Plugin
- RecentlyViewedService for managing product tracking
- ProductPageSubscriber for automatic product tracking
- CookieResponseSubscriber for cookie handling
- CMS Element "Zuletzt angesehen" with full configuration
- Three display modes: Slider, Grid, List
- Cookie and Session storage support
- Configurable cookie lifetime (30, 90, 180, 365 days)
- Automatic filtering of inactive/unavailable products
- Current product exclusion from recently viewed list
- FIFO principle with max 20 products
- German and English translations
- Automatic asset compilation on install/update
- AssetCompilerService for automatic theme compilation
- Shopware 6.6 and 6.7 compatibility

### Features
- Configurable per CMS element:
  - Custom heading
  - Number of products (1-20)
  - Display mode (slider, grid, list)
  - Fallback behavior (hide or show message)
  - Fallback message
  - Cookie enabled/disabled
  - Cookie lifetime
- Responsive design
- JavaScript slider plugin with navigation controls
- Works for logged-in and guest customers
- Can be used on all experience world page types

### Technical
- PHP 8.4+ required
- Shopware 6.6.0+ compatible
- PSR-4 autoloading
- Dependency Injection via services.xml
- Modern JavaScript ES6+ for storefront
- SCSS for styling
