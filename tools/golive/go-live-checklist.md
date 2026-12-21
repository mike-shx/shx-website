# Go-live checklist (V1, 21 December 2026)

Three ICUK accounts are involved:

| Account | What it is | Address |
|---|---|---|
| **shxlive** | The new live site (new, blank Linux account) | skillshivex.co.uk and www |
| **shxstaging** | Our password-protected manual test site | staging.skillshivex.co.uk |
| **shx1125** | The old WordPress site, kept as an archive | archive.skillshivex.co.uk |

The site goes up as `shx-site-icuk.zip`, built by the "Preview on GitHub Pages" run on the
`staging` branch and uploaded by hand through ICUK's File Manager. Nothing uploads automatically.
The zip's full file list is at the end of this checklist.

## Before you start
- [ ] In GitHub, go to Settings → Secrets and variables → Actions and delete `STAGING_FTP_SERVER`, `STAGING_FTP_USERNAME` and `STAGING_FTP_PASSWORD`. Nothing uses them any more.
- [ ] Have `shx-site-icuk.zip` from the latest green run (the one checked for go-live is from commit `ce1defb`, with the privacy date 21 December 2026).

## 1. Dry run on shxstaging (the test site)
- [ ] In File Manager on **shxstaging**, upload the zip and extract it into the site's top folder, **overwriting** existing files. Don't use any "delete remote files" or sync option: the hand-made `.htaccess` (the password protection) must stay.
- [ ] Delete leftovers that aren't in the zip's file list, such as `.ftp-deploy-sync-state.json`, the old `.php` pages and `includes/` folder, `deploy-test.txt` and any old folders. **Never delete `.htaccess` or `.htpasswd`.**
- [ ] At https://staging.skillshivex.co.uk (behind the password), test:
  - [ ] every page, from the header and footer links
  - [ ] the Bring a project form and the Join the hive form (a real test entry each; check the Sheet and the email alert, then delete the test rows)
  - [ ] the booking link after joining
  - [ ] a made-up address shows the "This page has flown the hive." page (shxstaging's `.htaccess` needs `ErrorDocument 404 /404.html` for this; add that one line if it isn't there)
  - [ ] the cookie banner: both buttons, and "Cookie settings" in the footer. Analytics never loads on this address, by design.
  - [ ] the note under the founder video, and that the video plays

## 2. Upload to shxlive (the new live account)
- [ ] In File Manager on **shxlive**, upload the same zip and extract it into the site's top folder.
- [ ] Delete any placeholder files ICUK created there (for example a default `index.html` or `index.php` that isn't ours, or a "coming soon" page). Compare against the zip's file list.
- [ ] Create the live `.htaccess` in the top folder with the text in `tools/golive/htaccess-go-live.txt` (everything between the two dashed lines).

## 3. The switch (in one sitting)
1. [ ] Screenshot **all** of skillshivex.co.uk's DNS records (A, AAAA, CNAME, MX, TXT and any others), so you can check them afterwards and roll back if needed.
2. [ ] Confirm https://archive.skillshivex.co.uk opens with a valid padlock (it's mapped to shx1125 and its certificate works).
3. [ ] As the **last step before moving the domain**: in WordPress on shx1125, Settings → General, change both "WordPress Address (URL)" and "Site Address (URL)" to `https://archive.skillshivex.co.uk` and save. (WordPress logs you out; log back in at https://archive.skillshivex.co.uk/wp-admin/.)
4. [ ] Point skillshivex.co.uk and www.skillshivex.co.uk at **shxlive**, and make sure both names serve the same folder.
5. [ ] Add the SSL certificate on shxlive and confirm it covers **both** skillshivex.co.uk and www.skillshivex.co.uk before testing anything else.

## 4. After the switch
- [ ] Check the MX and TXT records against the screenshot, so email and any verifications still work. Send yourself a test email to hello@skillshivex.co.uk.
- [ ] Test the redirects using the list at the end of `htaccess-go-live.txt`: each should land in one hop with the padlock, and nothing should say "too many redirects" (the redirect-loop check; the fix is in the same file).
- [ ] Analytics: in GA4, set the web data stream's address to https://skillshivex.co.uk. Then, in a private window:
  - [ ] before choosing, the browser's developer tools (Network tab) show nothing loading from `googletagmanager.com`
  - [ ] after "Accept analytics", your visit shows in GA4 under Reports → Realtime
  - [ ] after "Cookie settings" → "No thanks", the `_ga` cookies are gone (developer tools → Application → Cookies)
- [ ] Search Console: add a **Domain** property for skillshivex.co.uk, verified with the DNS (TXT) record it gives you. Then submit `https://skillshivex.co.uk/sitemap.xml` and use URL Inspection to request indexing of https://skillshivex.co.uk/.
- [ ] Suspend or delete **shx0725**, the old hacked archive.
- [ ] Secure the WordPress archive (shx1125): change all its passwords, update WordPress and its plugins, and password-protect archive.skillshivex.co.uk.
- [ ] Remove ICUK's GitHub integration from shxstaging, if ICUK lets you.
- [ ] Merge the "V1 go-live" pull request (staging → main) on GitHub.

## Still open (from earlier)
- [ ] **Cookie audit:** confirm the privacy page's "Cookies and similar technologies" section matches what the live site actually does. If anything else stores or reads information on a visitor's device, it goes to Mike; don't change the approved text without him.
- [ ] **Steph's quote:** Mike to confirm with Steph Thommen that she's happy with the home page quote and her full name and title.

## The zip's file list
Checked on 21 Dec 2026: the zip from commit `ce1defb` (SHA-256 `222956a67ea405b753deb97e01fe8face40c9882fd2e52b3404df8acba4bd22b`) has 55 files. No page has a noindex tag; `sitemap.xml`, `robots.txt` and `404.html` are there; there is no `.htaccess` or `.htpasswd`; the privacy page reads "Last updated: 21 December 2026".

Top-level folders: `case-studies/`, `css/`, `fonts/`, `how-it-works/`, `img/`, `join/`, `js/`, `our-story/`, `privacy/`, `project/`. Anything else in the site's top folder on ICUK, apart from `.htaccess` (and `.htpasswd` on shxstaging), is a leftover.

```
404.html
apple-touch-icon.png
case-studies/index.html
css/site.css
favicon.ico
favicon.svg
fonts/OFL-figtree.txt
fonts/OFL-newsreader.txt
fonts/OFL-onest.txt
fonts/figtree-latin-400-600.woff2
fonts/newsreader-latin-italic-400.woff2
fonts/onest-latin-600-800.woff2
how-it-works/index.html
icon-192.png
icon-512.png
img/avatars/core-1.jpg
img/avatars/core-2.jpg
img/avatars/core-3.jpg
img/avatars/core-4.jpg
img/avatars/core-5.jpg
img/avatars/core-6.jpg
img/avatars/core-7.jpg
img/avatars/member-1.jpg
img/avatars/member-10.jpg
img/avatars/member-11.jpg
img/avatars/member-2.jpg
img/avatars/member-3.jpg
img/avatars/member-4.jpg
img/avatars/member-5.jpg
img/avatars/member-6.jpg
img/avatars/member-7.jpg
img/avatars/member-8.jpg
img/avatars/member-9.jpg
img/logo.png
img/share/og-case-studies.jpg
img/share/og-home.jpg
img/share/og-how-it-works.jpg
img/share/og-join.jpg
img/share/og-our-story.jpg
img/share/og-project.jpg
img/story/chapter-1.jpg
img/story/chapter-2.jpg
img/story/chapter-3.jpg
img/story/chapter-4.jpg
img/story/novel.jpg
img/video/founder.jpg
index.html
join/index.html
js/site.js
our-story/index.html
privacy/index.html
project/index.html
robots.txt
site.webmanifest
sitemap.xml
```
