# Third-party notices (audit of components actually used)

Audit date: 2026-11-26. Sources: files in this repository, locally resolved package license files (Pub cache of the resolved versions), and official pages fetched on that date (listed per row). This is an engineering notice, **not legal advice and not a complete SBOM**. The project itself carries **no open-source license** (all rights reserved); third-party components below keep their own terms. Only technologies that are really used in this snapshot are listed; dormant code is marked as such.

## Mobile app (Flutter / Dart, `webey-mobile/`)
| Component | Where used | License (evidence) | Notes |
|---|---|---|---|
| Flutter SDK / `flutter`, `flutter_test` | app, tests | BSD-3-Clause (SDK notice) | Keep notices in redistributed builds. |
| `cupertino_icons` | icons | MIT (LICENSE file of the resolved package) | |
| `http`, `shared_preferences`, `url_launcher`, `image_picker`, `package_info_plus`, `flutter_lints` (dev) | app | BSD-3-Clause (LICENSE headers: Dart / Flutter / Chromium Authors) | `flutter_lints` is a development dependency. |
| `firebase_core`, `firebase_messaging` | push notifications | BSD-3-Clause for the Dart plugins (LICENSE header: Chromium Authors) | The Firebase service and its native SDKs are governed by Firebase / Google terms and their own notices: not individually verified. |
| `flutter_secure_storage` | token storage | BSD-3-Clause (LICENSE file) | |
| `flutter_map` | maps | BSD-3-Clause (LICENSE file) | |
| `latlong2` | map coordinates | Apache-2.0 (LICENSE file) | Apache-2.0 requires keeping license/NOTICE text when redistributing. |
| `geolocator`, `geocoding` | location | MIT (LICENSE files) | `geocoding` uses the platform geocoder, not Nominatim. |
| Transitive dependencies | build | **not enumerated** | Generate a full notice list (for example with `flutter pub deps` plus each package's LICENSE) before redistributing binaries. |

## Fonts
| Component | Where used | License (evidence) | Notes |
|---|---|---|---|
| Geist, Geist Mono | **current private app only** (this snapshot bundles no font files); visible in the screenshots | SIL OFL 1.1 (official repository https://github.com/vercel/geist-font lists OFL-1.1; notice file `fonts/OFL.txt` in the private app) | Keep the OFL notice when bundling or redistributing the font files. |
| Google Fonts (Inter, DM Serif Display, Plus Jakarta Sans, Space Grotesk, Material Symbols Rounded) | website pages, loaded at runtime from `fonts.googleapis.com` / `fonts.gstatic.com` | Google Fonts FAQ (https://fonts.google.com/faq): all fonts are open source and free for commercial use; most are SIL OFL, some Apache. Per-family licenses are known from the Google Fonts catalog (the first four SIL OFL 1.1; Material Symbols Apache-2.0) but were **not re-fetched family by family** | Runtime loading sends visitor IP addresses to Google: privacy/consent consideration for the site operator. |
| Font Awesome Free 6.4.0 / 6.5.0 | website icons (`fas fa-…`), loaded from cdnjs | Icons CC BY 4.0, fonts SIL OFL 1.1, code MIT (https://fontawesome.com/license/free). Attribution is required and is satisfied by the embedded comments in the unmodified CDN files, which must not be stripped | Do not use the "Font Awesome" name for the project. Brand icons are trademarks of their owners. |

## Maps and location
| Component | Where used | Terms (evidence) | Status |
|---|---|---|---|
| **CARTO basemap, raster `light_all`** | mobile maps (`salon_map_view.dart`, `business_location_picker.dart`, `business_location_settings_screen.dart`) via `https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}.png` | Official CARTO page (https://github.com/CartoDB/basemap-styles, fetched 2026-11-26): **an API key is required**; requests without a key are served with an "API key required" watermark; free key tiers (non-commercial up to 5M tile requests/month, commercial up to 1M/month; above that a commercial plan); terms at https://carto.com/legal/basemap-terms/; attribution "© OpenStreetMap, © CARTO" | **This snapshot uses the URL without a key (no `CARTO_BASEMAP_KEY` here)**, so tiles would be watermarked and the setup does not follow CARTO's current requirements. The in-app attribution text "© OpenStreetMap katkıcıları © CARTO" is present. The current private app has a build-time `CARTO_BASEMAP_KEY` option and warns when it is missing. Owner action: obtain a key, accept CARTO's terms, keep attribution. Screenshots are unaffected (tiles blocked; app placeholder shown). |
| OpenStreetMap data (via CARTO) | basemap data | ODbL; attribution "© OpenStreetMap contributors" (https://www.openstreetmap.org/copyright) | Satisfied by the in-app attribution; the mobile app does **not** call OSM's own tile servers. |
| OpenStreetMap tile servers (`tile.openstreetmap.org`) | `webey-site/js/kuafor-map.js` only | OSMF Tile Usage Policy (https://operations.osmfoundation.org/policies/tiles/, fetched 2026-11-26): requires `https://tile.openstreetmap.org/{z}/{x}/{y}.png` (not other subdomains), visible attribution, identifying User-Agent/Referer, caching, no bulk download | **Dormant code: no HTML page loads `kuafor-map.js`**, so no obligation applies today. If it is ever enabled it must switch to the exact URL (it uses `{s}.tile…`) and keep attribution. |
| Leaflet 1.9.4 (unpkg) | same dormant `kuafor-map.js` | BSD-2-Clause (known upstream license; not re-fetched) | Dormant; no obligation today. |
| Nominatim reverse geocoding (`nominatim.openstreetmap.org`) | website (`js/wb-geoloc.js`, `js/kuafor.js`) | OSMF Nominatim Usage Policy (https://operations.osmfoundation.org/policies/nominatim/, fetched 2026-11-26): max 1 request/second, valid Referer/User-Agent, visible attribution, ODbL data, end-user-triggered use only, no autocomplete/bulk | Requests are made from browsers on user action (browsers send a Referer; a custom User-Agent header is ignored by browsers). Visible attribution and rate limiting were **not verified**; consider a proxy with caching or another provider. |

## Other
| Component | Where used | Status |
|---|---|---|
| Firebase / Google (FCM, web Firebase references) | push, web | Firebase and Google service terms apply; not individually verified. |
| iyzico | payment integration code | Provider terms and branding permission unverified. |
| flagcdn.com | referenced by the site | Terms not verified. |
| Instagram / TikTok | outbound links only | No obligation from links. |
| PHP | backend | No vendored PHP libraries and no Composer manifest were found; PHP itself is a runtime dependency (PHP License for PHP; MySQL separate). |
| Stock-photo URLs in mobile mock data | `webey-mobile/lib/shared/mock/mock_data.dart` | Remote photos hot-linked in mock mode (third-party host terms, unverified). Not shown in the screenshots. |

## What this notice does not do
It does not grant any license to this project, does not replace each component's own license text, and does not clear brand/logo rights. Hero image/video that were previously in `webey-site` (provenance unknown) were removed from this branch; see `docs/ASSET_INVENTORY.md`.