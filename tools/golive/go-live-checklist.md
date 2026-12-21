# Go-live checklist

Things that must be done or confirmed before the new site replaces the live WordPress site.
Tick them off here as they're done.

- [ ] **Privacy page date.** In `site/privacy/index.php`, set `$privacy_updated` to the go-live date (for example `'15 January 2027'`). Until then the page shows the date it was built.
- [ ] **Cookie audit.** Confirm the "Cookies and similar technologies" section of the privacy page. If the audit finds anything else that stores or reads information on a visitor's device, it goes to Mike; don't change the approved text without him.
- [ ] **Steph's quote.** Mike to confirm with Steph Thommen that she's happy with the home page quote and her full name and title.
- [ ] **Google Analytics.** On the live site, accept analytics and check your visit shows in GA4's Realtime report; then choose "No thanks" via Cookie settings and check the `_ga` cookies are gone. Before accepting, check nothing loads from googletagmanager.com.
- [ ] **ICUK `.htaccess`.** Add the lines in `tools/golive/htaccess-go-live.txt` (the 404 page and the old-address redirects) by hand, then test them.
