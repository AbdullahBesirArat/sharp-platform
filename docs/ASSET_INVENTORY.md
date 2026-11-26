# Public asset inventory

Non-code media and third-party items tracked in this repository, classified by rights evidence. Classes: **OWNER_CONFIRMED** (owner statement, no documents reviewed), **THIRD_PARTY_LICENSED** (known third-party license), **UNKNOWN** (no evidence), **REMOVE_CANDIDATE** (unused or rights-unknown; removal needs an owner decision). This is the maintainer's assessment, not legal advice. Image pixels of the removed hero assets were not used as evidence; only metadata and references. For layout comparison the former hero (photograph and video) was looked at once in the browser.

| Path | Kind | Used by | Class | Notes / action |
| --- | --- | --- | --- | --- |
| `assets/screenshots/*.png` (14) | Sharp / Sharp Pro renders | README | OWNER_CONFIRMED + SYNTHETIC_DEMO | Web renders of the real apps in mock mode; owner-created demo data. |
| `webey-site/img/hero-cover.jpg`, `hero-cover.webp`, `webey-site/video/hero.mp4` | Former website hero image / hero video | were used by `index.html`, `css/index-sections.css`, `js/index.js`, `js/kuafor.js`, `service-worker.js`, og/twitter meta tags, `manifest.json` | **UNKNOWN → REMOVED in this branch** | Provenance undocumented; the video appeared to show a real person. Replaced by a project-created CSS brand gradient and `img/placeholder-cover.svg` (new, project-created); all references updated; og/twitter image now `img/icon-512.png` (owner brand icon). Earlier history still contains the removed files. |
| `webey-site/img/placeholder-cover.svg` | New neutral gradient cover used as image fallback | `js/index.js`, `js/kuafor.js`, `service-worker.js` | OWNER_CONFIRMED (created for this repository) | No third-party media. |
| `webey-site/icon-192.png` (1024x1024) | Site/app icon | referenced by name from several files | OWNER_CONFIRMED (brand) | Brand asset (owner-declared). Oversized for its name; optional cleanup. |
| `webey-site/img/icon-192.png`, `img/icon-512.png` | PWA / push icons | `manifest.json`, `service-worker.js`, `api/_push.php`, `index.html` | OWNER_CONFIRMED (brand) | Needed by the PWA; keep. |
| `webey-site/design/webey-flyer-brand.svg` | Brand flyer artwork | none | OWNER_CONFIRMED (brand), unused → REMOVE_CANDIDATE | Not referenced anywhere; safe to remove if not wanted. |
| Android/iOS/web launcher icons under `webey-mobile/` | App icons | build config | OWNER_CONFIRMED (brand) | Keep. |
| Fonts | none tracked in this snapshot | - | THIRD_PARTY_LICENSED (private app only) | The current private app bundles Geist / Geist Mono (SIL OFL 1.1, notice in `fonts/OFL.txt`); they appear in the screenshots. No font files in this snapshot. |
| Pub / JS libraries | no vendored JS libraries found | `pubspec.yaml`, CDN links | THIRD_PARTY_LICENSED | Verified from resolved package LICENSE files and official pages: see [`../THIRD_PARTY_NOTICES.md`](../THIRD_PARTY_NOTICES.md). Transitive dependencies are not enumerated. |
| Stock-photo URLs in mock data | `webey-mobile/lib/shared/mock/mock_data.dart` hot-links remote photos | mock mode only | THIRD_PARTY (terms of the photo host; unverified) | Not used in the screenshots (hosts were blocked). Consider replacing with local placeholders. |
| CARTO basemap / OpenStreetMap data | map basemap at runtime | app | THIRD_PARTY (terms checked 2026-11-26) | CARTO requires an API key; this snapshot uses the keyless URL (see notices). Not shown in the screenshots (tiles blocked). |

## Owner decisions needed
1. Hero media: resolved in this branch by removal and a CSS/SVG replacement; no action unless you want a licensed photo back (then keep proof of the license).
2. Unused flyer SVG: keep or remove.
3. Third-party package and map licenses: verify before any redistribution.

The 14 earlier screenshots were removed from this branch's tree; they remain in earlier Git history (removing files does not purge history).