# License and ownership

**No open-source license is granted.** Public visibility only makes files inspectable; it is not a license. All rights reserved pending the owner's decision. Third-party code, assets and services keep their own terms.

| Item | Evidence and open questions |
| --- | --- |
| Project source, name and brand | OWNER_CONFIRMED (owner statement, undocumented). No license file exists; reuse requires explicit permission. |
| Sharp / Sharp Pro name, logo and in-app brand text | OWNER_CONFIRMED (self-declared). Visible in the screenshots. |
| Geist and Geist Mono fonts | SIL OFL 1.1. The current private app bundles them with `fonts/OFL.txt`; they appear rendered in the screenshots. This snapshot does not include the font files. |
| Flutter SDK / BSD-3-Clause dependencies | The SDK notice was verified for `flutter` and `flutter_test`. |
| Third-party components | Audited in [`../THIRD_PARTY_NOTICES.md`](../THIRD_PARTY_NOTICES.md) (Pub packages, fonts, Font Awesome, CARTO/OSM). Summary below is superseded where they differ. |
| Hosted Pub packages (earlier summary) | License category UNVERIFIED for `firebase_core`, `firebase_messaging`, `flutter_map`, `flutter_secure_storage`, `geocoding`, `geolocator`, `http`, `image_picker`, `latlong2`, `package_info_plus`, `shared_preferences`, `url_launcher` and others; verify from resolved versions and transitive dependencies before distribution. |
| CARTO basemap / map data | Use is documented; exact layer, attribution (including OpenStreetMap, if used) and terms are UNVERIFIED. |
| Firebase / Google | SDK notices and service terms UNVERIFIED. |
| iyzico | Integration code only; provider terms and any branding permission UNVERIFIED. |
| Other media in this repository | See [`ASSET_INVENTORY.md`](ASSET_INVENTORY.md): provenance and rights UNVERIFIED. |

## Owner statement (recorded 2026-11-26)
The owner stated in writing (chat) that Sharp and Sharp Pro are entirely their own and that the salons and customers in the demo data are not real but were created by the owner. This is recorded as **OWNER_CONFIRMED (self-declared)** for the source, name and brand, and **SYNTHETIC_DEMO** for the demo salons/customers in the screenshots. No contracts or registrations were reviewed. The statement does **not** by itself cover third-party photos, fonts, icons, video or libraries; those keep their own terms (see [`ASSET_INVENTORY.md`](ASSET_INVENTORY.md)). Still no open-source license is granted.
## Questions for the owner (remaining)
- Hero image/video: removed from this branch because provenance was unknown (no question remains unless you want them restored).
- Who can authorize an open-source license, if one is ever wanted (none is granted today)?