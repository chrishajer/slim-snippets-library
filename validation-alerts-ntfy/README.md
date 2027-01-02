# Validation Alerts: ntfy

Formats [Gravity Forms Validation Alerts](https://github.com/chrishajer/gravityformsvalidationalerts) webhooks for ntfy. Validation Alerts posts its own JSON to the webhook URL, and ntfy expects a plain-text message with its options in headers, so the JSON would arrive as an unreadable notification. These snippets turn each alert into a ntfy message. There are two versions: pick the one you want.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Gravity Forms, Validation Alerts, Webhooks, ntfy |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity Forms 3.3.0, Validation Alerts 0.1.0-alpha.1, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

| Version | What ntfy shows |
|---|---|
| Minimal | A one-line push notification: the form, then the labels of the fields that failed. A digest shows the number of failures. |
| Complex | A Markdown notification with the form as its title, each failed field with its message, and the page it was submitted from. Failures are priority 4 with a warning icon, digests priority 3. Tapping it opens the form in the editor. |

## Files

- [`snippet-minimal.php`](snippet-minimal.php) and [`snippet-complex.php`](snippet-complex.php): the code. The JSON files have the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`validation-alerts-ntfy-minimal.slim-snippets.json`](validation-alerts-ntfy-minimal.slim-snippets.json) and [`validation-alerts-ntfy-complex.slim-snippets.json`](validation-alerts-ntfy-complex.slim-snippets.json): the files to import. Open one and click **Download raw file**.

## Set up ntfy

Pick a topic name that's hard to guess, and use `https://ntfy.sh/your-topic` as the URL. Anyone who knows a topic on ntfy.sh can read it, so don't use a simple name. If you run your own ntfy server, use its URL, and change `'ntfy.sh/'` in the snippet to your server's host.

## Import

1. Download the JSON file for the version you want.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Validation Alerts: ntfy (minimal)** or **Validation Alerts: ntfy (complex)** with its on/off toggle.
4. Go to **Forms > Settings > Validation Alerts**. Under **Webhook Alerts**, check **Send webhook alerts**, paste your ntfy URL into **Default Webhook URL**, and save.
5. Click **Send Test Webhook** to see the message in ntfy.

## Without Slim Snippets

You don't need Slim Snippets. The code is plain PHP: copy [`snippet-minimal.php`](snippet-minimal.php) or [`snippet-complex.php`](snippet-complex.php) into the Code Snippets plugin, a custom functionality plugin, or your theme's `functions.php`. Leave out the opening `<?php` line when you paste into a snippets plugin or into a file that already starts with one. Then follow steps 4 and 5 above.

## Notes

- Both versions only change alerts sent to a ntfy webhook URL, so alerts to other services, or to Zapier, Make, or your own endpoint, are left alone. Forms with their own webhook URL (**Override default webhook URL** in the form's settings) can point at different services, and snippets for different services can run side by side.
- **Activate only one version.** The minimal and complex versions change the same alerts, so with both active, the second one gets a request the first already changed.
- Both versions handle single failures and digests, and work with Privacy Mode, where messages and submitted values are left out.
- To publish to a topic that needs a login, add `'Authorization' => 'Bearer tk_…'` (an ntfy access token) to the headers in the snippet, and keep the token in `wp-config.php`.
- Header values must be plain ASCII. The complex version encodes a title with other characters (é, —, emoji) the way ntfy accepts (RFC 2047), so it doesn't arrive as question marks.
- ntfy turns a message over 4,096 bytes into an attachment, so the complex version cuts each message at 300 characters, lists the fields that fit, and says how many more there are.
- The complex version's body is Markdown, so it escapes characters such as `<`, `*`, and `_` in labels and messages; otherwise the ntfy web app would remove `<work>` from "Email <work>". ntfy renders Markdown in its web app and Android app; the iOS app shows it as plain text, with the `**` and backslashes visible. If you mostly read alerts on an iPhone, use the minimal version. A field with no message shows _(no message)_, or _(hidden by Privacy Mode)_ when Privacy Mode is enabled.
- ntfy can't show a time in each reader's timezone, so the complex digest shows its time period in the site's timezone (**Settings > General > Timezone**).
- Validation Alerts still adds its `Idempotency-Key` header to every request, including the ones these snippets change.

## Resources

- [Webhook payload](https://github.com/chrishajer/gravityformsvalidationalerts#webhook-payload): what Validation Alerts sends, which these snippets reshape.
- [`gform_validationalerts_webhook_args`](https://github.com/chrishajer/gravityformsvalidationalerts#gform_validationalerts_webhook_args): the Validation Alerts filter these snippets use.
- [ntfy: Sending messages](https://docs.ntfy.sh/publish/)
