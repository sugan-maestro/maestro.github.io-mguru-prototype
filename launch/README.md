# M-Guru website: launch version

31 December 2026. This is the PHP version of the approved prototype, for the company server.
Everything to upload is in `site/`. There are no passwords in it.

## Before launch

1. **Privacy and Terms:** get the wording approved, then set `legal_approved` to `true` in `site/includes/settings.php`. Until then both pages say "draft wording".
2. **Email address:** confirm that applications should go to `info@mguru.org`. To change it, edit `mail_to` in the same file.
3. **Meta Pixel:** the current site runs one on every page. It is left out here because the privacy wording does not mention it. If you still run Meta ads, decide this before launch. The security rule in `site/includes/site.php` also has to allow it.

4. **Class questions:** a trainer should read the short questions and answers in the "Batches stay at 15 students" picture on the home page (`TALK` in `site/assets/site/site.js`), and the example values in "Follow one signal".

## Moving it to the company repository as a branch

1. Make a new branch from the main branch, for example `website-redesign`.
2. Copy everything inside `site/` into the website folder of that branch, over the files there. Include `.htaccess` and `assets/site/.htaccess`, which are hidden files. Do not copy the `site` folder itself, and do not delete anything.
3. Look at the list of changes before you commit. It should only show the files in `site/`. `mail-config.php` must not be in it.
4. Open a pull request, test the branch on a test address as below, then merge.

Any later edit made to the company website after 31 December 2026 needs a look first, so that this copy does not undo it.

## Upload to a test address first

1. Copy everything inside `site/` to a test folder on the server. Include the two hidden files, `.htaccess` and `assets/site/.htaccess`.
2. Copy `mail-config.php` and the `lib/phpmailer` folder there from the current site. The forms use them to send email, exactly as now.
3. If the current `mail-config.php` is missing, the forms show "we could not send your details" and the phone number.

A test address is hidden from Google and does not count visits. Redirects between addresses only run on mguru.org.

## Check on the test address

- Open every page from the menu and the footer.
- Send one application and one question. Both emails must arrive in the inbox, not in spam, and Reply must go to the person who wrote.
- Open `/includes/form.php` and `/mail-config.php`. Both must say Forbidden.
- Open a wrong address. It must show "We could not find that page".

## Launch

1. **Back up the whole website folder first.** Going back means restoring this copy.
2. Copy everything inside `site/` over the current website. **Do not delete the folder first.** Keep `mail-config.php`, `lib/` and every other folder on the server.
3. Clear the Cloudflare cache.
4. Repeat the checks above on https://mguru.org. Also check that `http://mguru.org/contact.php` and `https://www.mguru.org/contact` both end at `https://mguru.org/contact`, and that other folders on the server still open.
5. In Google Search Console, submit `https://mguru.org/sitemap.xml`.

If every page shows a server error after the upload, restore the old `.htaccess` first. It is the one part that could not be tested on a real Apache server.

The old `header.php`, `footer.php`, `mail.php` and `iiot-syllabus.php` are not used any more. Remove them after a week without problems.

## Changing something later

| To change | Edit |
| --- | --- |
| Batch date, seats, fee, discount, class days, phone, email | `site/includes/facts.php` |
| Where form emails go, Google Analytics, form limit | `site/includes/settings.php` |
| The top and bottom of every page | `site/includes/header.php` and `footer.php` |

- If the date changes, change `BATCH_ISO`, `BATCH` and `BATCH_DAY` together. If the fee or discount changes, also change `FEE_NUM` and `FEE_MIN`.
- The brochure PDF, its four page pictures and the WhatsApp QR code do not change by themselves. Ask for new ones.

## How the forms work

- The server checks every field again, then emails the details. Nothing is saved on the server. If the email fails, the visitor is told and asked to call.
- Spam protection: a hidden box, a check that the form came from this website, and at most 20 forms an hour from one internet connection.
- They work without JavaScript.

## Security

- Pages may only run our own scripts, Google Analytics and Cloudflare's visit counter. To add a chat widget, map or video from another company, add its address to the rule in `site/includes/site.php`.
- The email password stays only in `mail-config.php` on the server. Never put that file on GitHub.
- The shared parts, mail settings, mail library and hidden files cannot be opened from a browser.
- Error details go to the server log, never onto a page.

Needs PHP 7.4 or newer, and Apache with `mod_rewrite`, which the current site already uses.
