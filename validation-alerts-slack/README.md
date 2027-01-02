# Validation Alerts: Slack

Formats [Gravity Forms Validation Alerts](https://github.com/chrishajer/gravityformsvalidationalerts) webhooks for Slack. Validation Alerts posts its own JSON to the webhook URL, and a Slack incoming webhook doesn't accept it. These snippets turn each alert into a Slack message. There are two versions: pick the one you want.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Gravity Forms, Validation Alerts, Webhooks, Slack |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity Forms 3.3.0, Validation Alerts 0.1.0-alpha.1, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

| Version | What Slack shows |
|---|---|
| Minimal | A one-line message: the form, then the labels of the fields that failed. A digest shows the number of failures. |
| Complex | A Block Kit message: a header, a field for each failed form field with its message (up to 10, Slack's limit for a section, with each message cut at 300 characters), and a line with the page, the time in each reader's timezone, the page it was submitted from, how many fields weren't shown, and an **Edit form** link. |

## Files

- [`snippet-minimal.php`](snippet-minimal.php) and [`snippet-complex.php`](snippet-complex.php): the code. The JSON files have the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`validation-alerts-slack-minimal.slim-snippets.json`](validation-alerts-slack-minimal.slim-snippets.json) and [`validation-alerts-slack-complex.slim-snippets.json`](validation-alerts-slack-complex.slim-snippets.json): the files to import. Open one and click **Download raw file**.

## Set up Slack

Create a Slack app with an [incoming webhook](https://docs.slack.dev/messaging/sending-messages-using-incoming-webhooks/), pick the channel, and copy the webhook URL. It looks like `https://hooks.slack.com/services/…`.

## Import

1. Download the JSON file for the version you want.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Validation Alerts: Slack (minimal)** or **Validation Alerts: Slack (complex)** with its on/off toggle.
4. Go to **Forms > Settings > Validation Alerts**. Under **Webhook Alerts**, check **Send webhook alerts**, paste your Slack URL into **Default Webhook URL**, and save.
5. Click **Send Test Webhook** to see the message in Slack.

## Without Slim Snippets

You don't need Slim Snippets. The code is plain PHP: copy [`snippet-minimal.php`](snippet-minimal.php) or [`snippet-complex.php`](snippet-complex.php) into the Code Snippets plugin, a custom functionality plugin, or your theme's `functions.php`. Leave out the opening `<?php` line when you paste into a snippets plugin or into a file that already starts with one. Then follow steps 4 and 5 above.

## Notes

- Both versions only change alerts sent to a Slack webhook URL, so alerts to other services, or to Zapier, Make, or your own endpoint, are left alone. Forms with their own webhook URL (**Override default webhook URL** in the form's settings) can point at different services, and snippets for different services can run side by side.
- **Activate only one version.** The minimal and complex versions change the same alerts, so with both active, the second one gets a payload the first already changed.
- Both versions handle single failures and digests, and work with Privacy Mode, where messages and submitted values are left out.
- Slack reads `&`, `<`, and `>` as formatting, so both versions escape them in form titles, labels, and messages.
- In the complex version, a field with no message shows _(no message)_, or _(hidden by Privacy Mode)_ when Privacy Mode is enabled.
- Validation Alerts still adds its `Idempotency-Key` header to every request.

## Resources

- [Webhook payload](https://github.com/chrishajer/gravityformsvalidationalerts#webhook-payload): what Validation Alerts sends, which these snippets reshape.
- [`gform_validationalerts_webhook_payload`](https://github.com/chrishajer/gravityformsvalidationalerts#gform_validationalerts_webhook_payload): the Validation Alerts filter these snippets use.
- [Slack: Sending messages using incoming webhooks](https://docs.slack.dev/messaging/sending-messages-using-incoming-webhooks/)
- [Slack: Block Kit](https://docs.slack.dev/block-kit/)
