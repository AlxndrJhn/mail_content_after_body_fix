<!--
  - SPDX-FileCopyrightText: 2026 Alex
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Mail Content After Body Fix

An unofficial add-on for the [Nextcloud Mail](https://github.com/nextcloud/mail) app. Mail only shows what is between `<body>` and `</body>`, but some emails have content outside of it:

- Some senders, for example Meetup, close the HTML document early and put the real content after it.
- Some companies' mail servers append a warning as a second document. Mail then shows only the warning.

With this app you see the whole email.

| Without this app | With this app |
| --- | --- |
| <img src="docs/before.png" alt="Email that only shows its first line" width="420"> | <img src="docs/after.png" alt="The same email with all of its content" width="420"> |

You no longer need this app once Mail has fixed [nextcloud/mail#14268](https://github.com/nextcloud/mail/issues/14268) (proposed fix: [nextcloud/mail#14383](https://github.com/nextcloud/mail/pull/14383)).

## Install

You need Nextcloud 32 to 35 with the Mail app.

1. Download `mail_content_after_body_fix.tar.gz` from the [releases](https://github.com/AlxndrJhn/mail_content_after_body_fix/releases).
2. Unpack it into the `custom_apps` (or `apps`) folder of your Nextcloud.
3. Click your profile picture in the top right corner and open **Apps**.

   <img src="docs/apps-menu.png" alt="Profile menu of Nextcloud with the entry Apps highlighted" width="307">

4. Choose **Disabled apps** in the sidebar and click **Enable** next to **Mail Content After Body Fix**.

   <img src="docs/enable.png" alt="Apps page with Disabled apps and the button Enable of Mail Content After Body Fix highlighted" width="700">

Instead of steps 3 and 4 you can run `occ app:enable mail_content_after_body_fix`.

Mail's files are not modified, so its updates work as usual.

## Uninstall

1. Open **Apps** as above, choose **Active apps** and click **Disable** next to **Mail Content After Body Fix**.
2. Choose **Disabled apps**, open the **…** menu next to **Mail Content After Body Fix** and click **Remove**.

   <img src="docs/remove.png" alt="Menu of Mail Content After Body Fix on the Apps page with the entry Remove highlighted" width="700">

Instead you can run `occ app:remove mail_content_after_body_fix`. Mail then behaves as before. Reload it if it is open.

## How it works

The app replaces Mail's `Html` service with [a subclass](lib/Service/FixedHtml.php). It moves content from before and after the body into it before Mail removes unsafe HTML. Emails without such content are not changed. Mail's own cleaning therefore still covers all of the content.

## Development

```
npm test          # unit tests, no dependencies needed
npm run package   # creates build/mail_content_after_body_fix.tar.gz
```

After each new version of Mail, open an email with content after `</body></html>` and one with content before `<html>`.
