# Legacy Superadmin removal

## Deleted files

- `api/superadmin/adjust-admin-created-at.php`
- `api/superadmin/business-detail.php`
- `api/superadmin/delete-user.php`
- `api/superadmin/stats.php`
- `api/superadmin/_auth.php`
- `api/superadmin/_bootstrap.php`
- `api/superadmin/app/appointments.php`
- `api/superadmin/app/boost-action.php`
- `api/superadmin/app/boost.php`
- `api/superadmin/app/business-detail.php`
- `api/superadmin/app/businesses.php`
- `api/superadmin/app/customers.php`
- `api/superadmin/app/dashboard.php`
- `api/superadmin/app/gallery.php`
- `api/superadmin/app/notifications.php`
- `api/superadmin/app/services.php`
- `api/superadmin/app/subscription-action.php`
- `api/superadmin/app/subscription-detail.php`
- `api/superadmin/app/subscriptions.php`
- `api/superadmin/app/_helpers.php`
- `api/superadmin/promo/create.php`
- `api/superadmin/promo/delete.php`
- `api/superadmin/promo/list.php`
- `api/superadmin/promo/toggle.php`
- `api/superadmin/promo/uses.php`
- `superadmin.html`
- `superadmin-app.html`
- `tools/create-superadmin.php`

## Edited files

- `api/wb_response.php` removed the central platform authorization helper and added legacy session destruction and cookie expiration on both session initialization paths.
- `api/_bootstrap.php` clears legacy sessions before authenticated endpoints read session data.
- `api/_public_bootstrap.php` clears legacy sessions before public endpoints and CSRF handling read session data.
- `api/admin/_bootstrap.php` clears legacy sessions before salon-owner authorization.
- `api/user/_bootstrap.php` clears legacy sessions before customer authorization.
- `api/csrf.php` clears legacy sessions before issuing a CSRF token.
- `api/auth/login.php` reads the role in the credential lookup and uses the existing failed-attempt path for legacy accounts. The method check now runs before database initialization, allowing GET to return 405 in this snapshot.
- `api/auth/google-login.php` requires the requested normal role in both Google ID and email lookups and returns a generic role mismatch.
- `api/auth/verify-otp.php` rejects legacy accounts with the existing invalid or expired-code response before writing a login session.
- `api/mobile/business/auth/login.php` limits password login to admin users with an `admin_users` record.
- `api/mobile/_auth.php` checks the current database role during bearer-token lookup.
- `api/session/me.php` removes the legacy session success response. The public bootstrap destroys the session so the existing unauthenticated response handles the request.
- `api/appointments/status.php` removes unrestricted appointment lookup by the legacy role.
- `api/appointments/export-ics.php` removes the legacy role bypass for session-based calendar exports.
- `js/profile.js` limits the frontend role check to admin.
- `README.md` removes the legacy directory entry and roadmap item.

## New files

- `database/drafts/2026_11_27_disable_legacy_superadmin_accounts.sql.txt` contains read-only audit queries, a commented transaction, and a commented future enum change. The draft was never applied.
- `tests/superadmin_removal_test.php` covers removed and retained paths, source references, session guards, and loopback HTTP behavior.
- `SUPERADMIN_REMOVAL_CHANGES.md` records this change and verification.

## Verification and limits

- `php -l` passed on all 15 edited or added PHP files.
- `node --check js/profile.js` passed.
- `php tests/superadmin_removal_test.php` passed 30 checks. All three retired URLs returned 404 and GET login returned 405.
- `php tests/campaigns_engine_test.php` passed 57 checks.
- This snapshot has no `db.php`. Database-backed login, OTP, bearer-token, and booking behavior was checked through source inspection, syntax checks, or path assertions. The HTTP smoke test used PHP’s local server.
- The draft demotion clears password and reset fields and revokes mobile sessions. Linked Google identities and password recovery need owner review before applying it because those flows could restore ordinary user access after demotion.
- No ambiguous files were removed.
