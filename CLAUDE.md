# SkillsHiveX website – house rules for Claude

## What this is
The public website for SkillsHiveX (SHX), a UK community that helps people find the right collaborators, shape the right work and move towards their next measurable success together.
Three places (from go-live, 21 Dec 2026):
- Live site: https://skillshivex.co.uk (and www), on the ICUK Linux account **shxlive**.
- Manual test site (password-protected): https://staging.skillshivex.co.uk, on the ICUK account **shxstaging**. Its `.htaccess` (the password) is managed by hand.
- Build preview (public, noindex): https://mike-shx.github.io/shx-website/, on GitHub Pages, updated by every push to `staging`.
- The old WordPress site is an archive at https://archive.skillshivex.co.uk (ICUK account shx1125).

Nothing uploads to ICUK automatically. Each green preview run builds `shx-site-icuk.zip`; Mike uploads it by hand through ICUK's File Manager, to shxstaging first to test, then to shxlive. The steps are in `tools/golive/go-live-checklist.md`.

## How the repo is laid out
- `site/` – everything that goes on the web. Only this folder is uploaded to the hosting.
- `site/index.php` – the home page. Each other page is a folder with its own `index.php`: `project/`, `join/`, `how-it-works/`, `case-studies/`, `our-story/`, `privacy/` (addresses like `/project/`). `site/404.php` is the not found page; the build makes it `/404.html`.
- `site/includes/header.php` and `site/includes/footer.php` – the shared header and footer, pulled into every page with PHP. Each page sets `$page`, `$title` and `$description` first; the header also writes the link preview tags from them. `site/includes/hive-strip.php` is the "Who's in the hive" section shared by Home, How it works and Join: change it there, not in the pages.
- `site/css/site.css`, `site/js/site.js`, `site/img/`, `site/fonts/` – shared styles, script, images and fonts. The fonts (Onest, Figtree, Newsreader) are hosted on the site, not loaded from Google: Latin only, just the weights in use (Onest 600–800, Figtree 400–600, Newsreader italic 400). Using a new weight means adding its file.
- Base address: the header sets `$base` from `SHX_BASE` (empty on ICUK, `/shx-website` on the preview). Every root path in PHP is written `<?= $base ?>/img/…`, `<?= $base ?>/project/` and so on; `site.js` gets it from `data-base` on `<html>`. Paths inside `site.css` must be relative (`../img/…`). Pages must not use `$_SERVER` or anything else that needs a web server, because the build runs them without one.
- `build/build.sh <output> <base> <noindex 0|1>` – turns the PHP pages into plain HTML with folder addresses (`/project/index.html`) and copies `css/`, `js/`, `img/`, `fonts/`, the icons and `site.webmanifest`. It works out the full site address for link previews from the base (`https://skillshivex.co.uk` for no base, `https://mike-shx.github.io` for `/shx-website`). It fails on PHP warnings, on root paths missing the base, and on noindex being where it shouldn't. Output goes in `_build/`, never committed.
- `.github/workflows/preview-pages.yml` – runs on each push to `staging`: publishes the preview build (base `/shx-website`, noindex tag, `robots.txt`) to GitHub Pages, and attaches the ICUK build (no base, no noindex) to the run as `shx-site-icuk.zip` for the manual upload to shxstaging and shxlive. The ICUK build gets its own `sitemap.xml` and a `robots.txt` that allows everything and points to it. The noindex tag and the blocking `robots.txt` must never go into the ICUK build, and the sitemap never goes into the preview (the build checks both).
- There is no upload workflow: the FTP deploy to ICUK was removed at go-live, so nothing can upload to shxstaging or shxlive by accident. Don't add one, or change workflows, without Mike's OK.
- GitHub settings this relies on: Pages source is "GitHub Actions", and the `github-pages` environment allows the `staging` branch.
- Forms: the project and join forms POST to a Google Apps Script web app (`tools/forms/Code.gs`, deployed by Mike from the SHX Google account; setup in `tools/forms/SETUP.md`). It writes to the "Projects" and "Join" tabs of a Google Sheet and emails an alert. The web app address and the contact email are set once in `site/includes/header.php` (`$forms_url`, `$contact_email`). Field names, option codes and length caps in the forms must match `FORMS` in Code.gs; the Sheet's header rows must match the field labels in order. After changing Code.gs, Mike pastes it into Apps Script and publishes a new version of the same deployment (the address stays the same). Never put the Sheet ID or alert address in the repo: they are Script Properties.
- Case studies: `content/case-studies.md` is the signed-off source of truth, with its own rules at the top. The text is copied exactly into `site/includes/case-studies-data.php`; `site/includes/case-studies.php` writes the cards (full cards on the Case studies page, short problem-and-outcome cards on the home and Bring a project pages) and the area filter buttons. Change the Markdown first, then the data file.
- Analytics: Google Analytics 4 (`$ga_id` in `header.php`) with Consent Mode v2 and the site's own consent banner (`footer.php`, `site.js`). Everything is denied by default; GA loads only after "Accept analytics" and only on `skillshivex.co.uk`, so the preview and shxstaging never send data. The choice is kept in localStorage; "Cookie settings" in the footer reopens the banner, and switching to "No thanks" deletes the `_ga` cookies. The privacy page's cookie section describes this: keep them in step.
- `tools/golive/htaccess-go-live.txt` – the full text of shxlive's `.htaccess` (the 404 page, the old-address redirects, and http/www to https://skillshivex.co.uk), created by hand in File Manager. A note, never a real `.htaccess`; never copy it to shxstaging. `tools/golive/go-live-checklist.md` – the go-live steps across the three ICUK accounts.
- `CLAUDE.md`, `README.md`, `.gitignore`, `.gitattributes`, `build/`, `tools/`, `content/` – repo files, never uploaded.

## Branches and publishing (most important)
- Always work on the `staging` branch. Never commit to or push `main`.
- Pushing to `staging` updates the GitHub Pages preview automatically. It never touches shxstaging or shxlive: those are updated by hand from the zip.
- After pushing, check the "Preview on GitHub Pages" run is green, then tell Mike what changed and give him the preview link to check.
- To publish, open a pull request from `staging` to `main`, then STOP. A person reviews and merges it. Never merge it yourself.
- Keep changes small and focused, one fix or feature per commit, with a clear commit message.

## Never
- Never write passwords, FTP details, API keys or other secrets into any file. These live only in GitHub Secrets.
- Never create or change `.htaccess` or `.htpasswd` files. Staging password protection is managed by hand on the server.
- Never delete or restructure `site/` without asking first.
- Never link to claude.ai, localhost, file:// or C:\ paths.

## Writing for the site: SHX brand voice
SHX sounds like a practical, generous collaborator: human, useful, curious and quietly confident.
- Human before corporate: clear, direct language, like a thoughtful project lead, not a platform brochure.
- Confident, not inflated: be specific (goal, risk, next action, who's involved). Don't overclaim.
- Generous, not transactional: value comes from introductions, advice, shared learning and project work.
- Structured but flexible: Agile discipline in service of collaboration, not bureaucracy.
- Phrases to use: "next measurable success", "how can we help you get there?", "pop-up teams", "share in success", "what might get in the way?", "right people, right work, right time", "trusted collaborators", "community members".
- Never use: "cheap freelancers", "talent pool", "bid for work", "resource allocation", "plug-and-play labour", "disrupting work", "hustle", "scale at all costs".
- UK English spelling.

## Open items
1. Forms are connected (Dec 2026) to a Google Sheet with email alerts, and the privacy page and the privacy line under each form are done. `content/privacy.md` is the source of truth for the privacy page, footer and home quote: change it first. What's still open (the cookie audit, Steph confirming her quote) is at the end of `tools/golive/go-live-checklist.md`.

## Working style
- If a request is unclear, ask one short question before changing things.
- Before a bigger change, say what you plan to do and wait for OK.
- When reporting back, keep it short: what changed, the staging link, anything Mike needs to decide.
