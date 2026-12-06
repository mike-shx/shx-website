# Setting up the website forms (Google Sheet + Apps Script)

The "Bring a project" and "Join the hive" forms send each submission to a small Google Apps Script. The script adds a row to a Google Sheet in the SHX Google Workspace account and emails an alert. This guide takes about 15 minutes. Do it signed in to the SHX Google Workspace account that should own the data.

The script is [`Code.gs`](Code.gs) in this folder. It holds no addresses or IDs, because this repository is public. You add those as Script Properties in step 3.

## 1. The Sheet

The Sheet lives in the SHX Google account. It needs two tabs, named exactly **Projects** and **Join**, with these headings in row 1, in this order:

| Tab | Row 1, from column A |
|---|---|
| **Projects** | Received (UK time) · Name · Email · Organisation · What needs doing · When · Budget · How they heard · Sent from |
| **Join** | Received (UK time) · Name · Email · LinkedIn · LinkedIn permission · Sent from |

- The script checks row 1 before every write. If a heading is renamed or moved, it saves nothing, emails nothing, and asks the visitor to email instead. That way data never lands in the wrong column.
- You can add your own columns (for example "Status" or "Notes") **after** "Sent from".
- Keep the Sheet private. Anyone you share it with can see every submission, so share it only with the people who answer enquiries.

Copy the Sheet's ID from its address. It's the long code between `/d/` and `/edit`:
`https://docs.google.com/spreadsheets/d/`**`THIS-PART`**`/edit`

## 2. Add the script

1. In the Sheet, open **Extensions → Apps Script**. A new script project opens.
2. Rename the project (top left), for example to **SHX website forms**.
3. Delete everything in `Code.gs` and paste in the whole of [`Code.gs`](Code.gs) from this folder (open it on GitHub and use the copy button).
4. Press **Save** (the disk icon).

## 3. Set the Script Properties

1. In the Apps Script editor, click **Project Settings** (the cog on the left).
2. Scroll to **Script Properties** and click **Add script property** for each of these:

| Property | Value |
|---|---|
| `SHEET_ID` | the Sheet ID from step 1 |
| `ALERT_EMAIL` | the address that should get an alert for each submission |

3. Optional, only if you want to change the spam cap (defaults: 10 per 10 minutes, 100 per day):

| Property | Value |
|---|---|
| `RATE_LIMIT_WINDOW` | most submissions accepted in any 10 minutes |
| `RATE_LIMIT_DAY` | most submissions accepted per day |

4. Click **Save script properties**.

Later you'll also see `_rate_recent` and `_rate_day` there. The script keeps its counts in them; leave them alone.

## 4. Authorise it

1. Go back to the editor (the `< >` icon on the left).
2. In the function menu at the top, pick **testSetup**, then click **Run**.
3. Google asks for permission. Click **Review permissions**, choose the SHX account, and allow it to:
   - see, edit, create and delete your spreadsheets (it only uses the one in `SHEET_ID`)
   - send email as you (the alerts)
4. If you see "Google hasn't verified this app": that's normal for your own script. Click **Advanced**, then **Go to SHX website forms (unsafe)**. It's your own code in your own account.

When it finishes, the log at the bottom says "All set: both tabs and header rows match". Check that a "SkillsHiveX forms: setup test" email arrived at `ALERT_EMAIL`. testSetup doesn't add any rows.

If it stops with an error instead:
- **About `SHEET_ID` or `ALERT_EMAIL`:** check step 3.
- **About a tab or a header row:** the error names the tab, the column and what it expected, for example *Column 5 should be "LinkedIn permission" but is "…"*. Fix that heading in the Sheet (see step 1) and run testSetup again.

## 5. Deploy it as a web app

1. Click **Deploy → New deployment**.
2. Click the cog next to "Select type" and choose **Web app**.
3. Fill in:
   - **Description:** `Website forms v1`
   - **Execute as:** **Me** (your SHX account). The script writes to your Sheet and sends the alerts as you.
   - **Who has access:** **Anyone**. The website's visitors aren't signed in to Google, so it has to accept anyone. The spam checks in the script handle the rest.
4. Click **Deploy**, and authorise again if asked.
5. Copy the **Web app URL**. It looks like `https://script.google.com/macros/s/…/exec`.
6. Paste it into a new browser tab. You should see: *The SkillsHiveX forms web app is running.*

## 6. Send me the address

Send Claude the **Web app URL** ending in `/exec` (not the one ending in `/dev`). It goes into the website, so it's not secret: anyone can see it in the page. Without the Script Properties, though, it can't do anything except accept form submissions.

## If "Anyone" isn't offered (Workspace settings)

Some Google Workspace accounts only offer "Anyone within SkillsHiveX". The website needs **Anyone**. A Workspace administrator can allow it:

1. Go to [admin.google.com](https://admin.google.com) → **Apps → Google Workspace → Drive and Docs → Sharing settings**.
2. Under **Sharing options**, set **Sharing outside of [your organisation]** to **ON** (you can still keep warnings on). This is the setting that usually controls whether Apps Script web apps can be opened by anyone.
3. Save, wait a few minutes, then repeat step 5.

If you can't or don't want to change that setting, tell me before trying anything else. The alternative, deploying from a separate personal Google account, would store submissions outside SHX's Workspace, and the privacy page would need to change to say so.

## Changing the script later

Editing the code doesn't change the live web app until you publish a new version. Use **Deploy → Manage deployments**, click the pencil on the existing deployment, set **Version: New version**, and click **Deploy**. That keeps the same address, so the website doesn't need changing. A **New deployment** would create a new address instead.

## Where to see what happened

- **Executions** (the list icon on the left in Apps Script) shows each submission, with any errors.
- Spam is dropped silently and isn't logged, so a quiet Sheet can mean "no submissions" or "only spam".
- Messages such as "Rate limit reached" mean the cap stopped a submission; the visitor was asked to email instead.

## Adding Cloudflare Turnstile later (if spam gets through)

Turnstile is Cloudflare's free, privacy-friendly alternative to a CAPTCHA. Most visitors never see a challenge. It needs a small change to the site and the script, which Claude can make. Your part:

1. Sign up at [dash.cloudflare.com](https://dash.cloudflare.com) (free), go to **Turnstile → Add widget**, and add the site's hostnames: `skillshivex.co.uk`, `staging.skillshivex.co.uk` and `mike-shx.github.io`.
2. Cloudflare gives you a **site key** (public; it goes in the website) and a **secret key** (private).
3. Add the secret key to the script as a Script Property called `TURNSTILE_SECRET`. Never send it to Claude or put it in the repo.
4. Send Claude the **site key**. Claude then:
   - adds the Turnstile widget to both forms
   - updates the script to check each submission's Turnstile token with Cloudflare before saving it
5. Paste the updated script into Apps Script and publish a new version (see "Changing the script later"). You'll be asked to authorise one more permission: connecting to an external service (Cloudflare).
6. Update the privacy page, because Turnstile sends some visitor information to Cloudflare.
