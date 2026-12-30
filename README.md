<!--
  - SPDX-FileCopyrightText: 2026 Alex
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Mail Content After Body Fix

An unofficial add-on for the [Nextcloud Mail](https://github.com/nextcloud/mail) app. Some senders, for example Meetup, close the HTML document early and put the real content after `</body></html>`. Mail does not show that content. With this app you see the whole email.

You no longer need this app once Mail has fixed [nextcloud/mail#14268](https://github.com/nextcloud/mail/issues/14268) (proposed fix: [nextcloud/mail#14383](https://github.com/nextcloud/mail/pull/14383)).

## Install

You need Nextcloud 32 to 35 with the Mail app.

1. Download `mail_content_after_body_fix.tar.gz` from the [releases](https://github.com/AlxndrJhn/mail_content_after_body_fix/releases).
2. Unpack it into the `custom_apps` (or `apps`) folder of your Nextcloud.
3. Enable **Mail Content After Body Fix** in the app settings, or run `occ app:enable mail_content_after_body_fix`.

Mail's files are not modified, so its updates work as usual. Disable the app to go back to Mail's own behaviour.

## How it works

The app replaces Mail's `Html` service with [a subclass](lib/Service/FixedHtml.php). It moves the content after `</body></html>` back into the body before Mail removes unsafe HTML. Mail's own cleaning therefore still covers all of the content.

## Development

```
npm test          # unit tests, no dependencies needed
npm run package   # creates build/mail_content_after_body_fix.tar.gz
```

After each new version of Mail, open an email with content after `</body></html>`.
