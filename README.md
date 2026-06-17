# Moodle Filter: movingimage video embed (filter_movingimageembed)

Iframe-only filter that converts movingimage video URLs in Moodle content into embedded players.

- Component: `filter_movingimageembed`
- Moodle: 4.5+
- License: GNU GPL v3 or later

Installation
- Copy this folder to: /path/to/moodle/filter/movingimageembed/
- Visit Site administration → Notifications to complete installation

Configuration
- Site administration → Plugins → Filters → movingimage video embedding
- Settings:
  - Base URL (e.g. https://e.video-cdn.net/video)
  - Maximum width (caps the player width; the player scales responsively
    down to fit narrower containers)
  - Height (optional; leave empty or 0 to use the standard 16:9 ratio)

Notes
- Embedding is iframe-only.
- The player is responsive: it never exceeds the configured maximum width
  and shrinks to fit its container, defaulting to a 16:9 aspect ratio.

Releases
- Version: v3.0 (2026061703)
- Maturity: stable

Support
- This plugin is part of the movingimage Moodle Connector suite.
- Issues: please include Moodle version, plugin version, and reproduction steps.

Copyright (C) 2025 lern.link GmbH, Vadym Nersesov
