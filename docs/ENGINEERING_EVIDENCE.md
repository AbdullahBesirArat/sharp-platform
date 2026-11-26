# Engineering evidence

Two different trees are involved; do not mix them.

## 1. This repository (older public snapshot, mobile `1.1.0+6`)
An earlier snapshot repository of the same code ran Flutter analysis, Flutter tests and a PHP syntax lint successfully in June 2026; that run belongs to a different (now private) repository and is not linked here. This repository's own CI status must be read from its Actions tab. Neither says anything about the current private source or about runtime/database behavior.

## 2. Private workspace (not published here)
Recorded on 2026-11-26 in the private workspace (mobile `0aa93a1`, version `1.1.2+22`; backend `077f9cc`, with local test updates):

| Check | Recorded result |
| --- | --- |
| Flutter analysis | no issues |
| Flutter tests | 632 passed |
| Android debug builds | customer and business flavors passed |
| PHP CLI suites | 15 passed, 863 assertions |
| PHP syntax | 336 files linted without errors |

The PHP suites cover search, availability, multi-service booking, notifications and session revocation, but they largely **inspect source structure**; they are not runtime or database integration tests. Live MySQL concurrency was not tested (no MySQL available), provider delivery and production payment behavior are unverified. A Gitleaks scan of the two private histories (2026-11-26) reported zero findings within its scope; Gitleaks does not inspect image pixels or binaries.

These private results are not reproducible from this repository and are not CI evidence for the current code.
## 3. Legacy superadmin removal (2026-11-27)
The central superadmin feature was removed from this portfolio version (panel pages, `api/superadmin/*`, creation tool, role checks); the retired role fails closed (login refused, sessions cleared, bearer tokens rejected). Evidence:
- **This tree:** `php -l` on all 260 PHP files without errors; `node --check` on all JS files; new standalone suite `webey-site/tests/superadmin_removal_test.php` 30 passed (including loopback HTTP: the removed endpoints and pages return 404, the web login still answers 405 to GET); `campaigns_engine_test.php` 57 passed. A manual probe confirmed that a session carrying the retired role is cleared on the next request.
- **Isolated copy of the private workspace (same change set, not published):** all 16 PHP suites passed (895 assertions) including 32 for the removal; Flutter `analyze` reported no issues and `flutter test` passed 632 tests (the mobile code does not reference the removed feature).
- Not verified: database-backed sign-ins, any deployed server (code removal does not disable accounts or sessions there), and runtime/database integration.
- Features that depended on the removed panel and are now inert: manual approval of Sharp Pro boost requests and manual subscription actions, and creation of new promo codes (applying existing promo codes still works). See `webey-site/SUPERADMIN_REMOVAL_CHANGES.md`.
