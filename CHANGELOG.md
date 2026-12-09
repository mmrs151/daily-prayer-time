# Changelog

## [2026.12.09] - 2026-12-09

### Added
- Embed a dedicated prayer time page in a regular WordPress page or builder using `[dpt_embed]`.

### Fixed
- Isolated the Digital Screen Prayer Time template from site-wide theme and page builder styles while preserving the plugin's screen settings and custom CSS.
- Stopped disabled Ishraq and Zawal shortcodes from displaying midnight.
- Handled Quran verse filters that return no matches.

---

## [2026.11.29] - 2026-11-29

### Fixed
- Restored the original HTML of daily horizontal and vertical tables by default for existing custom CSS. The redesigned layout remains available with `layout="modern"`.
- Removed visible Hijri date HTML tags from the redesigned headers and escaped imported Hijri date text.
- Made `scripts/build-svn-package.sh` executable from the shell.

### Added
- Expanded the local WordPress shortcode gallery with original and modern layout variants for release checks.

---

## [2026.10.30] - 2026-10-30

### Added
- Optional weekday scheduling for individual digital-screen media slides. Slides without a schedule still display daily.
- WordPress integration checks for shortcodes, screen templates, CSV import, scheduled slides, and selected security regressions.

### Changed
- Refreshed horizontal and vertical daily timetable layouts.
- Improved weekday checkbox visibility in the admin settings.
- Raised the minimum supported PHP version to 8.2.
- Raised the minimum supported WordPress version to 6.6 and protected the timetable year reset with a nonce.

---

## [2026.08.20] - 2026-08-20

### Fixed
- Individual start-time shortcodes (`[fajr_start]`, `[zuhr_start]`, `[asr_start]`, `[maghrib_start]`, `[isha_start]`) now keep showing today's start time until the prayer's Jamat/Iqamah time has passed before switching to tomorrow's time. Previously they rolled over to tomorrow's value the minute the start time passed.

---

## [2026.05.09] - 2026-05-09

### Added
- Add remove slider button to Digital Screen settings - allows users to remove unwanted sliders

### Fixed
- Fix slider option deletion - removed sliders are now properly deleted from database
- Fix malformed CSS in getTableBackgroundStyles
- Fix seamless ticker - duplicate content and animate 0 to -50% for continuous loop

### Enhancement
- GPU acceleration for digital screen animations - improved performance on low-end devices
  - Added `will-change`, `transform: translateZ(0)`, `backface-visibility` to scroll ticker
  - Added `will-change: opacity` to blink, carousel fade, and clock pulse animations

---

## [2026.05.05] - 2026-05-05
- Previous release
