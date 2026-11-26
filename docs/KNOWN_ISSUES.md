# Known issues (confirmed defects)

## Salon ratings tab shows a hard-coded star distribution
- **Where:** the customer app's salon-detail screen, ratings/reviews tab (`webey-mobile/lib/features/customer/presentation/salon_detail_screen.dart` in the current private source, and the same hard-coded values exist in this snapshot at webey-mobile/lib/features/customer/presentation/salon_detail_screen.dart line ~2177).
- **What:** the star-distribution bars are drawn from fixed percentages (about 88 / 9 / 2 / 1 / 0 %) and the "5 stars" count is set to the total review count, while all other counts are zero. These values are not computed from real per-star data, so the bars cannot match the displayed average rating (for example 4.9 with every review counted as 5 stars).
- **Impact:** misleading rating breakdown. It was found while preparing screenshots; the ratings screen is deliberately **not** included in the screenshot set.
- **Status:** confirmed in the current private source and in this snapshot, **not fixed**. No app logic was changed for portfolio purposes.
- **Recommended fix:** return real per-star counts from the API and compute the bars from them, or hide the distribution until it is available.