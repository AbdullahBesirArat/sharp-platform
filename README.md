# Sharp & Sharp Pro

**Sharp** is a customer Android app for finding salons and barbers, checking service availability and booking appointments. **Sharp Pro** is the business app for managing calendars, staff, services, gallery, policies and notifications. Both are flavors of one Flutter codebase and talk to a role-scoped PHP JSON API backed by MySQL, with Firebase Cloud Messaging for notifications.

- [Sharp (customer) on Google Play](https://play.google.com/store/apps/details?id=tr.com.webey.beauty)
- [Sharp Pro (business) on Google Play](https://play.google.com/store/apps/details?id=tr.com.webey.business)

> Package IDs (`tr.com.webey.beauty`, `tr.com.webey.business`) keep the legacy "Webey" name (also used in some file and folder names); the product brand is **Sharp** and **Sharp Pro**. Repository: `sharp-platform`.

> **Read this first — snapshot notice.** This repository is a **portfolio-safe, sanitized public snapshot** derived from an older public snapshot (mobile version `1.1.0+6`) and published with a **fresh single-commit history** (older snapshot dated 2026-06-23). It is **not** the current application source: the current private source is newer (mobile `1.1.2+22`) and is not published here. The screenshots below show the **current** Sharp and Sharp Pro interface, which this older snapshot does not fully reproduce. Production credentials, signing keys, deployment configuration and user data are excluded. No open-source license is granted.

---

## Product overview

- **Customers (Sharp)** discover salons, browse services and staff, check availability, book appointments, manage deposits and cancellations, and receive notifications.
- **Businesses (Sharp Pro)** manage their profile, services, staff, gallery, bookings, campaigns, deposit and cancellation policies, and notification preferences.

A shared PHP API and MySQL schema back both apps; a static marketing and legal website rounds out the platform.

## Screenshots

These 14 screenshots show the **current Sharp and Sharp Pro interface**. They are **not Android device screenshots**: they are web renders of the real Flutter screens running in the apps' built-in mock modes with **synthetic demo data** (no real customers, accounts, payments, third-party photos or location services). All salons, people, addresses and dates are fictional demo data created by the owner ("Demo Salon 01", "Demo Uzman A", "Demo Müşteri 01", ...); none of them is a real business or customer. Image slots show the app's placeholder instead of photos. The method and its limits are documented in [`assets/screenshots/README.md`](assets/screenshots/README.md).

### Sharp (customer)

<table>
  <tr>
    <td align="center"><img src="assets/screenshots/01_sharp_home.png" alt="Sharp home screen with search, filters and categories" width="230"><br><sub>Home</sub></td>
    <td align="center"><img src="assets/screenshots/02_sharp_discover.png" alt="Sharp discover list with salon cards" width="230"><br><sub>Discover</sub></td>
    <td align="center"><img src="assets/screenshots/03_sharp_salon_services.png" alt="Sharp salon detail showing services and prices" width="230"><br><sub>Salon services</sub></td>
  </tr>
  <tr>
    <td align="center"><img src="assets/screenshots/04_sharp_salon_staff.png" alt="Sharp salon detail showing staff cards" width="230"><br><sub>Salon staff</sub></td>
    <td align="center"><img src="assets/screenshots/05_sharp_appointments.png" alt="Sharp upcoming appointments" width="230"><br><sub>My appointments</sub></td>
    <td align="center"><img src="assets/screenshots/06_sharp_notifications.png" alt="Sharp notifications list" width="230"><br><sub>Notifications</sub></td>
  </tr>
</table>

### Sharp Pro (business)

<table>
  <tr>
    <td align="center"><img src="assets/screenshots/07_sharppro_welcome.png" alt="Sharp Pro welcome screen" width="230"><br><sub>Welcome</sub></td>
    <td align="center"><img src="assets/screenshots/08_sharppro_dashboard.png" alt="Sharp Pro dashboard with today's appointments" width="230"><br><sub>Dashboard</sub></td>
    <td align="center"><img src="assets/screenshots/09_sharppro_business_hub.png" alt="Sharp Pro business hub menu" width="230"><br><sub>Business hub</sub></td>
    <td align="center"><img src="assets/screenshots/10_sharppro_salon_management.png" alt="Sharp Pro salon management menu" width="230"><br><sub>Salon management</sub></td>
  </tr>
  <tr>
    <td align="center"><img src="assets/screenshots/11_sharppro_services.png" alt="Sharp Pro services and prices" width="230"><br><sub>Services</sub></td>
    <td align="center"><img src="assets/screenshots/12_sharppro_gallery.png" alt="Sharp Pro gallery management" width="230"><br><sub>Gallery</sub></td>
    <td align="center"><img src="assets/screenshots/13_sharppro_cancellation_policy.png" alt="Sharp Pro cancellation policy settings" width="230"><br><sub>Cancellation policy</sub></td>
    <td align="center"><img src="assets/screenshots/14_sharppro_notification_preferences.png" alt="Sharp Pro notification preferences" width="230"><br><sub>Notification preferences</sub></td>
  </tr>
</table>

---

## Core features

**Customer app:** salon discovery and search, salon profiles with services and staff, appointment booking with availability selection, favorites, campaign visibility, deposit information, cancellation flow, notifications.

**Business app:** profile, service and staff management, staff photos, gallery, appointment calendar, campaigns, deposit and cancellation policies, notification settings.

**Backend:** domain-organized PHP endpoints (`auth`, `appointments`, `business`, `services`, `staff`, `calendar`, `billing`, `notifications`, `push`, `profile`, `session`, `settings`, `public`, `admin` (salon-owner endpoints), plus a `mobile` namespace); PDO with prepared statements; versioned SQL migrations; OTP-gated registration and password reset; FCM device-token registration and push; SMTP/SMS integrations; CSRF protection and security headers.
## Architecture

```mermaid
flowchart TD
    subgraph Mobile
        C["Customer Flutter App<br/>tr.com.webey.beauty"]
        B["Business Flutter App<br/>tr.com.webey.business"]
    end

    API["PHP REST API<br/>(domain-organized endpoints)"]
    DB[("MySQL Database<br/>schema + migrations")]
    FCM["Firebase Cloud Messaging<br/>(push notifications)"]
    WEB["Public Website<br/>(marketing + legal/compliance)"]

    C -->|HTTPS / JSON| API
    B -->|HTTPS / JSON| API
    API --> DB
    API -->|device tokens / push| FCM
    FCM -.->|notifications| C
    FCM -.->|notifications| B
    WEB --> API
```

---

## Tech Stack

**Mobile (Flutter / Dart)**
- Flutter (Dart SDK `^3.11`), Material Design
- `http` for API communication
- `flutter_secure_storage`, `shared_preferences` for local persistence
- `firebase_core`, `firebase_messaging` for push notifications
- `flutter_map` + `latlong2` for maps, `geolocator` + `geocoding` for location
- `image_picker`, `url_launcher`, `package_info_plus`
- `flutter_lints` for static analysis

**Backend**
- PHP (PDO + MySQL, prepared statements, strict mode)
- MySQL with versioned SQL migrations
- SMTP / Brevo email, pluggable SMS providers
- Firebase Cloud Messaging (server-side push)

**Web**
- Static HTML/CSS/JS marketing and compliance site
- Service worker / PWA manifest

---

---

## Verification and CI evidence (scope matters)

| Evidence | What it covers | What it does NOT cover |
|---|---|---|
| This repository's own GitHub Actions workflow (`.github/workflows/ci.yml`: Flutter analyze + Flutter tests, PHP syntax lint, standalone PHP tests) | Runs on this snapshot; see the Actions tab for the real, current status (a PASS badge is **not** claimed here) | The current private source; runtime or database behavior |
| Private-workspace results recorded 2026-11-26 (mobile `0aa93a1` v1.1.2+22, backend `077f9cc`): Flutter analyze clean, 632 Flutter tests passed, customer and business debug APK builds passed, 15 PHP CLI suites passed (863 assertions) | The **private** workspace only; not reproducible from this repository | The public snapshot; CI on the current code (none exists); these PHP suites mostly inspect source structure and are **not** runtime or database integration tests |

CI for this repository covers only the code in this repository (an older public snapshot); it is **not** evidence for the current private code. An earlier, separate snapshot repository had its own passing run; it is not linked here. Details: [`docs/ENGINEERING_EVIDENCE.md`](docs/ENGINEERING_EVIDENCE.md).

## Features not offered (legacy superadmin removed)

The legacy central superadmin panel was removed. Consequently this portfolio **does not offer**: central approval of Sharp Pro boost requests, manual platform-level subscription management, or platform-level creation of promo codes (existing promo codes can still be applied). Salon owners manage only their own salon.

## Known limitations

Not claimed as complete: two-writer database concurrency for bookings, idempotent booking after a lost network response, FCM device-token invalidation on logout, end-to-end production payment security, CI for the current private version. A confirmed UI defect (hard-coded star distribution on the salon ratings tab) is recorded as a real app bug. See [`docs/KNOWN_LIMITATIONS.md`](docs/KNOWN_LIMITATIONS.md) and [`docs/KNOWN_ISSUES.md`](docs/KNOWN_ISSUES.md).

---
## Local Setup

A condensed guide follows; see [`docs/setup.md`](docs/setup.md) for full detail.
All values shown are **placeholders** — never use real credentials.

### Prerequisites
- Flutter SDK (Dart `^3.11`) and Android Studio / Xcode toolchains
- PHP 8.x and MySQL 8.x for the backend
- A Firebase project (for push notifications)

### Run the Customer app
```bash
cd webey-mobile
flutter pub get
flutter run -t lib/main_customer.dart --flavor customer
```

### Run the Business app
```bash
cd webey-mobile
flutter run -t lib/main_business.dart --flavor business
```

> Place your own `android/app/google-services.json` (see
> `google-services.json.example`) and `android/key.properties`
> (see `key.properties.example`) before building release artifacts.

### Demo without a backend (mock mode)

The app has built-in mock switches (compile-time flags in `webey-mobile/lib/core/config/api_config.dart`: WEBEY_USE_MOCK_APPOINTMENTS, WEBEY_USE_MOCK_AUTH, WEBEY_USE_MOCK_BOOKING, WEBEY_USE_MOCK_BUSINESS, WEBEY_USE_MOCK_DISCOVERY, WEBEY_USE_MOCK_NOTIFICATIONS, WEBEY_USE_MOCK_PROFILE). Example for the customer app:

```bash
cd webey-mobile
flutter run -t lib/main_customer.dart --flavor customer \
  --dart-define=WEBEY_USE_MOCK_AUTH=true --dart-define=WEBEY_USE_MOCK_DISCOVERY=true \
  --dart-define=WEBEY_USE_MOCK_APPOINTMENTS=true --dart-define=WEBEY_USE_MOCK_NOTIFICATIONS=true \
  --dart-define=WEBEY_USE_MOCK_PROFILE=true --dart-define=WEBEY_USE_MOCK_BOOKING=true```n
Mock mode uses the app's built-in sample data; bookings cannot be completed in it. This snapshot (`1.1.0+6`) is older than the interface shown in the screenshots, so its screens will differ. Mock mode was used only to produce the screenshots of the current private source; it is not a production configuration.

### Backend configuration
1. Point a PHP 8 server at `webey-site/`.
2. Configure the database via environment variables (see `.env.example`):
   `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. For email/SMS/payments, set the corresponding env vars or copy the example
   config files (`_iyzico_config.php.example`, `api/keys/email.php.example`) to
   their real names and fill in your own keys.

### Database configuration
```bash
mysql -u <user> -p <db_name> < webey-site/database/schema.sql
# then apply migrations in date order:
#   webey-site/database/migrations/*.sql
```

### Environment variables
Copy `.env.example` and provide values through your server environment
(Apache `SetEnv`, Nginx `fastcgi_param`, or cPanel Environment Variables).
`webey-site/db.php` reads these and falls back to safe local defaults.

---

---

## Repository structure

```
sharp-platform/
|-- webey-mobile/        # Flutter app: Sharp (customer) + Sharp Pro (business), build flavors
|   |-- lib/ (app, core, features, shared)
|   |-- android/ ios/ test/ pubspec.yaml
|-- webey-site/          # PHP API + MySQL schema + public website
|   |-- api/ database/ core/ css/ js/ *.html
|-- docs/                # architecture, setup, evidence, limitations, issues, license/ownership, asset inventory
|-- assets/screenshots/  # 14 current Sharp / Sharp Pro screenshots (mock data) + provenance notes
|-- .github/workflows/   # CI: Flutter analyze/test + PHP lint
```

Two entry points (`main_customer.dart`, `main_business.dart`) drive the two apps from one codebase using Flutter build flavors.
---

## Security notes

Production credentials, signing keys, deployment configuration and user data are excluded; examples use placeholders. This repository was created with a **fresh Git history**: no commits from earlier public repositories of the project are carried over. A secret scan (Gitleaks, text only) of the full history and the tree reports 0 findings; scanners cannot inspect image pixels and zero findings is not proof of safety. The legacy central **superadmin** feature (panel, endpoints, creation tool) was **removed** from this portfolio version; salon owners (`admin` role) manage only their own salon. See [`SECURITY.md`](SECURITY.md).

## Project status

An actively developed product; this public repository is an older sanitized snapshot maintained for portfolio purposes and may differ from the current application.

## License and ownership

The owner states that Sharp and Sharp Pro are entirely their own work and brand (OWNER_CONFIRMED, self-declared; no documents reviewed); the demo salons and customers are fictional. **No open-source license is granted.** Public visibility is not a license. This repository is shared for portfolio and evaluation only; all rights reserved. Do not reuse, redistribute or deploy the code, brand assets or screenshots without explicit permission. Third-party components and services keep their own terms (see [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md), [`docs/LICENSE_AND_OWNERSHIP.md`](docs/LICENSE_AND_OWNERSHIP.md) and [`docs/ASSET_INVENTORY.md`](docs/ASSET_INVENTORY.md)). The former website hero photo/video (unknown provenance) was removed and replaced by a CSS brand background.