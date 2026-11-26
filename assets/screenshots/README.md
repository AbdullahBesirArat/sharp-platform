# Screenshots (provenance and limits)

14 screenshots of the **current Sharp (customer) and Sharp Pro (business) interface**, 1171 x 2532 px (390 x 844 logical px at 3x), PNG without metadata.

## How they were produced
- The real Flutter screens of the current private source (mobile `1.1.2+22`) were built for **web** (no Firebase) with the apps' built-in **mock modes** and run locally; the canvas was read back at 3x. They are **web renders, not Android device screenshots.**
- No real backend, account, customer data, payment, notification, third-party photo or location/geocoding service was used. External hosts were blocked, so image slots and the map show the app's own placeholders.
- Mock fixture values (salon and person names, addresses, dates) were replaced with clearly synthetic ones ("Demo ...") in an isolated copy; no UI element, label or layout was changed and nothing was drawn on top of the images.
- Login used the app's local mock auth with synthetic values only.

## Limits
- This public repository is an older snapshot (`1.1.0+6`); it does not contain the interface shown here. The images illustrate the product, not the code in this repository.
- All salons, people and addresses are fictional demo data created by the owner (for example "Demo Salon 01/02/...", "Demo Uzman A", "Demo Müşteri 01"); they are not real businesses or customers.
- The Sharp / Sharp Pro name, logo and in-app brand text belong to the owner (owner-declared); no license is granted to reuse them. This statement does not cover third-party fonts, libraries or media.
- The fixture names in the screenshots (`Demo Salon 01`, `Demo Uzman A` ...) were applied only in the isolated screenshot copy; the mock data in this snapshot's source still uses its older sample names, which the owner states are fictional too.
- Reviewed visually by the maintainer's tooling (not a third-party audit). Secret scanners cannot verify image pixels.
- Screens intentionally not shown: booking flow, ratings/reviews (see [`../../docs/KNOWN_ISSUES.md`](../../docs/KNOWN_ISSUES.md)), campaigns, analytics.

| File | App | Screen |
|---|---|---|
| 01_sharp_home.png | Sharp | Home |
| 02_sharp_discover.png | Sharp | Discover |
| 03_sharp_salon_services.png | Sharp | Salon detail, services |
| 04_sharp_salon_staff.png | Sharp | Salon detail, staff |
| 05_sharp_appointments.png | Sharp | My appointments |
| 06_sharp_notifications.png | Sharp | Notifications |
| 07_sharppro_welcome.png | Sharp Pro | Welcome |
| 08_sharppro_dashboard.png | Sharp Pro | Dashboard |
| 09_sharppro_business_hub.png | Sharp Pro | Business hub |
| 10_sharppro_salon_management.png | Sharp Pro | Salon management |
| 11_sharppro_services.png | Sharp Pro | Services |
| 12_sharppro_gallery.png | Sharp Pro | Gallery |
| 13_sharppro_cancellation_policy.png | Sharp Pro | Cancellation policy |
| 14_sharppro_notification_preferences.png | Sharp Pro | Notification preferences |