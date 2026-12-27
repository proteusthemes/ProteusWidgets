# Changelog

All notable changes to ProteusWidgets are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

This file documents the v3.x → 5.0 line. The parallel 4.x line (used by WoonderShop) is unaffected by these changes and is not slated to receive a 5.0 upgrade.

## [Unreleased]

### Added

- Finnish, Ukrainian, Greek and Mexican Spanish translations. They are machine-translated and not yet reviewed by a native speaker; corrections are welcome.

### Changed

- The Czech, Danish, Dutch, French, German, Italian, Polish, Portuguese, Russian, Slovenian, Spanish, Swedish and Turkish translations cover every string, and the wrong or unnatural strings in them are corrected. The added and corrected strings are machine-translated and not yet reviewed by a native speaker.
- Short strings with more than one possible meaning and strings with placeholders carry translator comments. No string changes.

### Fixed

- Choosing a file or image with a widget's upload button enables the save button on the Widgets screens and in the Customizer. So does dragging rows into a new order in the Accordion, Pricing List and Testimonials widgets.
- The Latest News widget shows the right day and month in languages whose short month names contain a space, such as Chinese and Mongolian.
- The Google Map widget keeps percent-encoded characters (such as `%20` or `%C3%A9`) in custom pin icon URLs when saved.
- The Number Counter form shows a saved speed of 0 instead of 1000, so saving the widget again no longer brings the animation back.
- A new Testimonials widget starts with a translated title.

## [5.1.3] – 2026-12-18

### Fixed

- The Number Counter script no longer logs a console error on every scroll when a Number Counter widget has no counters.

## [5.1.2] – 2026-12-07

### Fixed

- Saving a page in SiteOrigin Page Builder gives every widget its own ID. Pages built before mid-2017 can hold widgets that share one, and WPML then shows one widget's translation on all of them. Re-save such a page to repair it.
- The Testimonials widget title can be translated with WPML String Translation in themes that print it with its HTML.

## [5.1.1] – 2026-12-06

### Fixed

- The Featured Page widget shows the translated page on WPML sites. It checked for a function WPML does not define.
- Icon Box and Skype widget titles in sidebars can be translated with WPML String Translation, keeping any HTML in the title.

### Removed

- The package's `wpml-config.xml`, which WPML does not read from a theme's `vendor/` folder. Themes declare their widgets in their own `wpml-config.xml`.

## [5.1.0] – 2026-11-13

Accessibility fixes toward WCAG 2.1 AA.

### Changed

- Accordion items open with a `<button class="accordion__toggle">` instead of a link inside the `h4.panel-title`, and the list and panels are no longer marked as tabs: each panel is a region labelled by its heading. Themes that style `.panel-title a` need the same rules for the button.
- Testimonials and About Us carousels no longer mark their slides as a listbox.

### Fixed

- Social Icons and Person Profile icon links name their network for screen readers, taken from the icon class, skipping Font Awesome modifier and style classes (or the link's host), and hide the icon itself from them.
- The Featured Page picture link, which repeats the title link, is hidden from screen readers and skipped by Tab.
- The Facebook widget's iframe has a title.

## [5.0.4] – 2026-10-14

### Fixed

- Repeating items keep text such as `&amp;` or `&lt;b&gt;` unchanged when a widget form is opened and saved again.

## [5.0.3] – 2026-10-03

Security hardening and bug fixes.

### Fixed

- Repeating items with malformed rows or non-numeric ids no longer break widget saves, forms or views, and testimonial ratings render as zero to five stars.
- Person Profile keeps its portrait when the theme replaces the image with a carousel.
- Social Icons, Person Profile and About Us keep percent-encoded characters (such as `%20` or `%C3%A9`) in link and image URLs when saved. Addresses that were already saved without these characters cannot be restored and must be re-entered.
- Widgets saved before their form was opened, or with every item removed, save and render without PHP messages. An emptied Social Icons list no longer prints an empty link, and Author widgets saved before they were opened keep the default user.
- Repeating fields load in the block-based widget editor, and saving a form that did not show a list keeps that list's items.
- The Facebook widget uses Facebook's Page Plugin, the Testimonials widget labels its previous and next buttons correctly, hides an empty title and uses the full width for a single testimonial, the Dribbble social icon displays, and the Number Counter number field accepts only numbers.

## [5.0.2] – 2026-10-03

### Fixed

- Widget saves now retain defaults for missing settings and accept empty repeating fields without PHP errors when SiteOrigin re-saves stored instances.
- Number Counter keeps an empty progress value hidden, and legacy single testimonials retain their content when saved.
- Repeating items saved without an id get unique ids, so the widget form no longer merges them into one.
- The single-testimonial form keeps its fields after the widget is saved before it is opened.
- `PW_Functions::get_attachment_image_srcs()` skips sizes without a width instead of printing a `0w` candidate.

## [5.0.1] – 2026-05-22

### Fixed

- `PW_Functions::get_attachment_image_srcs()` now skips sizes where `wp_get_attachment_image_src()` returns `false` (or any non-array), preventing PHP warnings when an attachment is missing or a requested size is unavailable (#20, #21).

## [5.0.0] – 2026-05-21

> Major release. Downstream theme maintainers consuming ProteusWidgets via Composer should review the **Breaking changes** section below before upgrading from 3.16.x.

### Breaking changes

- PHP 8.0 or newer is now required. `composer.json` declares `"php": ">=8.0"`. ProteusWidgets 5.0 depends on `league/plates` releases that require PHP 8+.

### Added

- This `CHANGELOG.md`, following Keep a Changelog conventions.
- Widget views now emit both Bootstrap 3 and Bootstrap 4 grid class names (`col-N` alongside `col-xs-N`, `offset-N` alongside `col-xs-offset-N`) so themes on either grid keep rendering correctly. Affects `widgets/views/widget-author.php` and `widgets/views/widget-testimonials.php`.
- `bin/check-dep-age.php` plus `.github/workflows/dep-age.yml`: CI gate that rejects locked dependencies less than 7 days old (closes #19).
- `.github/workflows/tests.yml`: PHPUnit runs on every PR and push to `master`, against PHP 8.5 with a MySQL 9 service and both WordPress 7.0.0 and latest.
- PHPUnit suite integration with the official WordPress test library via `bin/install-wp-tests.sh` and `tests/bootstrap.php` (`4ca0ae9`).
- Sparse-widget rendering test coverage in `tests/test-sparse-widget-instances.php`.

### Changed

- i18n pipeline migrated from Grunt to WP-CLI scripts in `package.json` (`npm run i18n:pot`, `i18n:po`, `i18n:mo`, `i18n`) (`e56019e`).
- `LICENSE` replaced with `LICENSE.md` to match the GPL 2.0 only text actually offered (`50a57de`).
- `composer.json` `license` SPDX id updated from the deprecated `GPL-2.0+` to `GPL-2.0-or-later`.
- `composer.json` now declares the PHP 8.0+ runtime floor.
- `league/plates` Composer constraint relaxed from `^3.4.0` to `^3.1.1`.
- `composer.lock` regenerated; `require-dev` now pins `phpunit/phpunit ^9.6` and `yoast/phpunit-polyfills ^2.0`.

### Fixed

- Sparse widget instances no longer warn under PHP 8 — `wp_parse_args()` defaults applied before widget rendering (#18, `394f2b9`). Coverage now includes all widget render paths under WordPress 7.0 (`453aac6`).
- Opening Time no longer triggers PHP 8.5's non-canonical `(double)` cast deprecation (`453aac6`).
- `widgets/views/widget-author.php` grid markup is now usable under Bootstrap 4 themes (previously Bootstrap 3 only).
- `widgets/views/widget-testimonials.php` grid markup is now usable under Bootstrap 3 themes at the xs breakpoint (regression introduced in `5963892`, April 2024).

### Removed

- Travis CI configuration (`aa4b637`) — replaced by GitHub Actions.
- `Gruntfile.js`-driven i18n — superseded by WP-CLI scripts.

[Unreleased]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.1.3...HEAD
[5.1.3]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.1.2...v5.1.3
[5.1.2]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.1.1...v5.1.2
[5.1.1]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.1.0...v5.1.1
[5.1.0]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.0.4...v5.1.0
[5.0.4]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.0.3...v5.0.4
[5.0.3]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.0.2...v5.0.3
[5.0.2]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.0.1...v5.0.2
[5.0.1]: https://github.com/proteusthemes/ProteusWidgets/compare/v5.0.0...v5.0.1
[5.0.0]: https://github.com/proteusthemes/ProteusWidgets/compare/v3.16.14...v5.0.0
