# Known limitations

Gaps in the reviewed private workspace; not claimed as complete. Grades reflect release risk.

| Open item | Risk | Why it matters | Recommended verification or change |
| --- | --- | --- | --- |
| Two-writer booking guarantee | High | The exact-start hold constraint and transactional overlap checks leave cross-writer behavior unverified, particularly for overlapping ranges with different start times. | Lock the same staff-day row (`SELECT ... FOR UPDATE`) in every write path, or enforce occupancy with unique slot rows. Race two independent connections against a throwaway MySQL in Docker/CI and assert only one overlapping booking commits. |
| Idempotent booking after a lost response | High | A retry can hit a consumed hold or a conflict after the original booking committed. | Store a customer-scoped idempotency key under a unique constraint inside the booking transaction and return the original result on replay. Test by dropping the first response after commit. |
| FCM device-token invalidation on logout | Med | Session revocation can leave a device registration eligible for notifications, including on a shared device. | Deactivate the installation token on logout and retire the previous token on refresh. Test account switching and offline logout. |
| End-to-end production payment security | High | Integration code exists; callback authenticity, replay protection and reconciliation are unverified in production. | Use isolated provider test credentials and verify callback authenticity, amount/order binding, duplicate handling and reconciliation. |
| CI for the current private version | Med | Local verification and the old public workflow cover different trees. | Run a reviewed workflow on the exact approved revisions and keep the run reference. |

See also [`KNOWN_ISSUES.md`](KNOWN_ISSUES.md) for a confirmed app defect.