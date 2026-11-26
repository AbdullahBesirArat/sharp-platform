# Portfolio notes

Copy for GitHub, CV and LinkedIn. Claims describe the **current product** (Sharp 1.1.x on Google Play); this public repository is an older sanitized snapshot, so not every feature is visible in its code. No metrics are claimed.

## Repository description

> Sharp & Sharp Pro: customer and business Flutter apps (one codebase, two flavors), a role-scoped PHP JSON API and MySQL, with Firebase push. Older sanitized public snapshot; no open-source license.

## Suggested topics

```
flutter, dart, php, mysql, rest-api, mobile-app, firebase-cloud-messaging, booking-system, appointment-scheduling, portfolio
```

## CV (EN)

> Built Sharp and Sharp Pro as separate Android flavors of a shared Flutter codebase. Integrated service-aware discovery, multi-service booking, business calendars and role-specific Firebase Cloud Messaging. Added offline PHP contract checks that inspect source structure (not runtime or database integration tests).

## LinkedIn (EN)

> Sharp helps customers find salons and book multiple services in one appointment. Sharp Pro helps businesses manage calendars, staff and services. Both apps share Flutter components and use role-scoped PHP APIs.

## Links

- [Sharp on Google Play](https://play.google.com/store/apps/details?id=tr.com.webey.beauty)
- [Sharp Pro on Google Play](https://play.google.com/store/apps/details?id=tr.com.webey.business)

## Talking points (verified against the code and records)

- One Flutter codebase, two published apps via build flavors and separate entry points.
- Feature-first layering (`core`, `features`, `shared`); role-scoped backend endpoints; PDO prepared statements.
- Booking uses a hold token and transactional overlap checks; cross-writer concurrency is **not** verified (see [`KNOWN_LIMITATIONS.md`](KNOWN_LIMITATIONS.md)).
- Honest scope: old CI covers only this snapshot; private results are not reproducible from this repo; one confirmed UI defect is documented in [`KNOWN_ISSUES.md`](KNOWN_ISSUES.md).