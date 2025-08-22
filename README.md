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
  - Player width/height (0 for automatic)

Notes
- Embedding is iframe-only.
- Width/height are applied via attributes and inline style; theme CSS can still override.

Releases
- Version: v3.0 (2025052800)
- Maturity: stable

Support
- This plugin is part of the movingimage Moodle Connector suite.
- Issues: please include Moodle version, plugin version, and reproduction steps.

Copyright (C) 2025 lern.link GmbH, Vadym Nersesov
