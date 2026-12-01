/**
 * SkillsHiveX website forms → Google Sheet, with an email alert for each submission.
 *
 * Deployed as a web app (Execute as: Me, Who has access: Anyone). Setup steps: tools/forms/SETUP.md.
 * This file is in a public repository, so it holds no addresses or IDs. It reads them from
 * Script Properties (Project Settings → Script Properties):
 *
 *   SHEET_ID           required  the ID of the Google Sheet (the long code in its address)
 *   ALERT_EMAIL        required  where the alert for each submission is sent
 *   RATE_LIMIT_WINDOW  optional  most submissions accepted per 10 minutes (default 10)
 *   RATE_LIMIT_DAY     optional  most submissions accepted per day, UK time (default 100)
 *
 * The script also keeps two counters of its own in Script Properties (_rate_recent, _rate_day).
 * Leave those alone; deleting them only resets the counts.
 *
 * What it does with each submission:
 *   1. Spam checks (hidden honeypot field, sent within 3 seconds of the page loading, more than
 *      2 links). Spam is dropped silently: no row, no email, and the reply still says ok.
 *   2. Required fields, allowed options and length caps. If these fail, the reply is an error
 *      and the site asks the visitor to email instead.
 *   3. The rate cap, to protect the daily email allowance. Over the cap, the reply is an error.
 *   4. Adds a row to the form's tab (created with headers if missing) and emails the alert.
 */

var WINDOW_MINUTES = 10;
var MIN_SECONDS = 3;
var MAX_LINKS = 2;
var TIME_ZONE = 'Europe/London';

// The two forms. Option values are short codes sent by the site; the Sheet and email show the labels.
var FORMS = {
  project: {
    tab: 'Projects',
    subject: 'New project brief',
    fields: [
      { key: 'name', label: 'Name', required: true, max: 100 },
      { key: 'email', label: 'Email', required: true, max: 254, email: true },
      { key: 'org', label: 'Organisation', max: 150 },
      { key: 'what', label: 'What needs doing', required: true, max: 5000 },
      { key: 'when', label: 'When', options: {
        month: 'This month', quarter: 'Next three months', year: 'Later this year', unsure: 'Not sure yet' } },
      { key: 'budget', label: 'Budget', options: {
        'under-5k': 'Under £5k', '5k-25k': '£5k–£25k', '25k-50k': '£25k–£50k', '50k-plus': '£50k+', unsure: 'Not sure' } },
      { key: 'source', label: 'How they heard', max: 300 }
    ]
  },
  join: {
    tab: 'Join',
    subject: 'New join request',
    fields: [
      { key: 'name', label: 'Name', required: true, max: 100 },
      { key: 'email', label: 'Email', required: true, max: 254, email: true },
      { key: 'linkedin', label: 'LinkedIn', required: true, max: 300 },
      { key: 'linkedin_ok', label: 'May we look at their LinkedIn profile?', required: true, options: {
        yes: 'Yes, use my profile to get a picture of my skills', no: "No, I'll tell you myself" } }
    ]
  }
};

/** Opening the web app address in a browser shows this, to confirm the deployment works. */
function doGet() {
  return ContentService.createTextOutput('The SkillsHiveX forms web app is running.');
}

/** Receives a form submission (sent by site.js as ordinary form data). */
function doPost(e) {
  try {
    var p = (e && e.parameter) || {};
    var form = FORMS[p.form];
    if (!form) return reply_({ ok: false, error: 'invalid' });

    // 1. Spam: drop silently.
    if (isSpam_(p, form)) return reply_({ ok: true });

    // 2. Required fields, options and lengths.
    var values = validate_(p, form);
    if (!values) return reply_({ ok: false, error: 'invalid' });

    var props = PropertiesService.getScriptProperties();
    var sheetId = props.getProperty('SHEET_ID');
    var alertEmail = props.getProperty('ALERT_EMAIL');
    if (!sheetId || !alertEmail) {
      console.error('SHEET_ID or ALERT_EMAIL is not set in Script Properties');
      return reply_({ ok: false, error: 'setup' });
    }

    // 3 and 4 run one submission at a time, so the counts stay right.
    var lock = LockService.getScriptLock();
    if (!lock.tryLock(20000)) return reply_({ ok: false, error: 'busy' });
    try {
      if (!underRateLimit_(props)) {
        console.warn('Rate limit reached; submission not saved');
        return reply_({ ok: false, error: 'busy' });
      }
      var page = clean_(p.page, 300);
      var sheet = saveRow_(sheetId, form, values, page);
      sendAlert_(alertEmail, form, values, page, sheet.getParent().getUrl() + '#gid=' + sheet.getSheetId());
      countSubmission_(props);
    } finally {
      lock.releaseLock();
    }
    return reply_({ ok: true });
  } catch (err) {
    console.error(err && err.stack ? err.stack : err);
    return reply_({ ok: false, error: 'server' });
  }
}

/** Honeypot filled in, sent too quickly (or no timing at all), or too many links. */
function isSpam_(p, form) {
  if (String(p.website || '').trim() !== '') return true;
  var elapsed = parseFloat(p.elapsed);
  if (!(elapsed >= MIN_SECONDS)) return true;
  var links = 0;
  form.fields.forEach(function (f) {
    var m = String(p[f.key] || '').match(/https?:\/\/|www\./gi);
    links += m ? m.length : 0;
  });
  return links > MAX_LINKS;
}

/** Returns the cleaned values in column order, or null if anything required is missing or invalid. */
function validate_(p, form) {
  var out = [];
  for (var i = 0; i < form.fields.length; i++) {
    var f = form.fields[i];
    var raw = String(p[f.key] || '').trim();
    if (f.options) {
      if (raw === '') { if (f.required) return null; out.push(''); continue; }
      if (!Object.prototype.hasOwnProperty.call(f.options, raw)) return null;
      out.push(f.options[raw]);
      continue;
    }
    if (raw === '' && f.required) return null;
    if (raw.length > f.max) return null;
    if (f.email && raw !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(raw)) return null;
    out.push(clean_(raw, f.max));
  }
  return out;
}

/** Trims, caps length, strips control characters (keeping line breaks). */
function clean_(value, max) {
  return String(value || '').replace(/[\u0000-\u0009\u000B\u000C\u000E-\u001F\u007F]/g, '').trim().slice(0, max);
}

/** Stops the Sheet treating text that starts with = + - @ as a formula. */
function asText_(value) {
  return /^[=+\-@]/.test(value) ? "'" + value : value;
}

function underRateLimit_(props) {
  var perWindow = parseInt(props.getProperty('RATE_LIMIT_WINDOW'), 10) || 10;
  var perDay = parseInt(props.getProperty('RATE_LIMIT_DAY'), 10) || 100;
  var now = Date.now();
  var recent = JSON.parse(props.getProperty('_rate_recent') || '[]').filter(function (t) {
    return now - t < WINDOW_MINUTES * 60 * 1000;
  });
  var day = dayCount_(props);
  return recent.length < perWindow && day.count < perDay;
}

function countSubmission_(props) {
  var now = Date.now();
  var recent = JSON.parse(props.getProperty('_rate_recent') || '[]').filter(function (t) {
    return now - t < WINDOW_MINUTES * 60 * 1000;
  });
  recent.push(now);
  var day = dayCount_(props);
  props.setProperties({ _rate_recent: JSON.stringify(recent), _rate_day: day.date + '|' + (day.count + 1) });
}

function dayCount_(props) {
  var today = Utilities.formatDate(new Date(), TIME_ZONE, 'yyyy-MM-dd');
  var parts = String(props.getProperty('_rate_day') || '').split('|');
  return { date: today, count: parts[0] === today ? (parseInt(parts[1], 10) || 0) : 0 };
}

/** Adds the row to the form's tab, creating the tab and its header row if needed. */
function saveRow_(sheetId, form, values, page) {
  var sheet = ensureTab_(SpreadsheetApp.openById(sheetId), form);
  var received = Utilities.formatDate(new Date(), TIME_ZONE, 'yyyy-MM-dd HH:mm:ss');
  sheet.appendRow([received].concat(values.map(asText_), [asText_(page)]));
  return sheet;
}

/** Returns the form's tab, creating it with a bold, frozen header row if it's missing or empty. */
function ensureTab_(ss, form) {
  var sheet = ss.getSheetByName(form.tab) || ss.insertSheet(form.tab);
  if (sheet.getLastRow() === 0) {
    var headers = ['Received (UK time)'].concat(form.fields.map(function (f) { return f.label; }), ['Sent from']);
    sheet.appendRow(headers);
    sheet.getRange(1, 1, 1, headers.length).setFontWeight('bold');
    sheet.setFrozenRows(1);
  }
  return sheet;
}

/** Plain-text alert. Replying to it goes straight to the person who filled in the form. */
function sendAlert_(to, form, values, page, sheetUrl) {
  var lines = form.fields.map(function (f, i) { return f.label + ': ' + (values[i] || '–'); });
  var body = lines.join('\n') + '\n\nSent from: ' + (page || '–') + '\nSheet: ' + sheetUrl +
    '\n\nReply to this email to answer them directly.';
  var name = values[0], email = values[1];
  MailApp.sendEmail({
    to: to,
    subject: form.subject + ': ' + name,
    body: body,
    replyTo: email,
    name: 'SkillsHiveX website'
  });
}

function reply_(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}

/**
 * Run this once from the editor (select testSetup, then Run). It asks for the permissions the
 * script needs, checks the Script Properties, creates both tabs with their headers, and sends a
 * test alert to ALERT_EMAIL. It doesn't add any rows or count towards the rate cap.
 */
function testSetup() {
  var props = PropertiesService.getScriptProperties();
  var sheetId = props.getProperty('SHEET_ID');
  var alertEmail = props.getProperty('ALERT_EMAIL');
  if (!sheetId) throw new Error('Set SHEET_ID in Project Settings → Script Properties first.');
  if (!alertEmail) throw new Error('Set ALERT_EMAIL in Project Settings → Script Properties first.');
  var ss = SpreadsheetApp.openById(sheetId);
  Object.keys(FORMS).forEach(function (k) { ensureTab_(ss, FORMS[k]); });
  MailApp.sendEmail({
    to: alertEmail,
    subject: 'SkillsHiveX forms: setup test',
    body: 'The forms script can write to "' + ss.getName() + '" and send alerts to this address.\n\n' + ss.getUrl(),
    name: 'SkillsHiveX website'
  });
  console.log('All set: tabs ready in "' + ss.getName() + '", test alert sent to ' + alertEmail +
    '. Emails left today: ' + MailApp.getRemainingDailyQuota());
}
