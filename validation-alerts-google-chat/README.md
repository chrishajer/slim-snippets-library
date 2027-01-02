# Validation Alerts: Google Chat

Formats [Gravity Forms Validation Alerts](https://github.com/chrishajer/gravityformsvalidationalerts) webhooks for Google Chat. Validation Alerts posts its own JSON to the webhook URL, and a Google Chat space doesn't accept it. These snippets turn each alert into a Google Chat message. There are two versions: pick the one you want.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Gravity Forms, Validation Alerts, Webhooks, Google Chat |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity Forms 3.3.0, Validation Alerts 0.1.0-alpha.1, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

| Version | What Google Chat shows |
|---|---|
| Minimal | A one-line message: the form, then the labels of the fields that failed. A digest shows the number of failures. |
| Complex | A card: a header with the form, page, and time, a line for each failed field with its message (up to 10 fields, messages cut at 300 characters), the page it was submitted from, and an **Edit form** button. |

## Files

- [`snippet-minimal.php`](snippet-minimal.php) and [`snippet-complex.php`](snippet-complex.php): the code. The JSON files have the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`validation-alerts-google-chat-minimal.slim-snippets.json`](validation-alerts-google-chat-minimal.slim-snippets.json) and [`validation-alerts-google-chat-complex.slim-snippets.json`](validation-alerts-google-chat-complex.slim-snippets.json): the files to import. Open one and click **Download raw file**.

## Set up Google Chat

In the Google Chat space, open **Apps & integrations**, add a webhook, and copy its URL. It looks like `https://chat.googleapis.com/v1/spaces/…`. See [Google's guide](https://developers.google.com/workspace/chat/quickstart/webhooks).

## Import

1. Download the JSON file for the version you want.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Validation Alerts: Google Chat (minimal)** or **Validation Alerts: Google Chat (complex)** with its on/off toggle.
4. Go to **Forms > Settings > Validation Alerts**. Under **Webhook Alerts**, check **Send webhook alerts**, paste your Google Chat URL into **Default Webhook URL**, and save.
5. Click **Send Test Webhook** to see the message in Google Chat.

## Without Slim Snippets

You don't need Slim Snippets. The code is plain PHP: copy [`snippet-minimal.php`](snippet-minimal.php) or [`snippet-complex.php`](snippet-complex.php) into the Code Snippets plugin, a custom functionality plugin, or your theme's `functions.php`. Leave out the opening `<?php` line when you paste into a snippets plugin or into a file that already starts with one. Then follow steps 4 and 5 above.

## Notes

- Both versions only change alerts sent to a Google Chat webhook URL, so alerts to other services, or to Zapier, Make, or your own endpoint, are left alone. Forms with their own webhook URL (**Override default webhook URL** in the form's settings) can point at different services, and snippets for different services can run side by side.
- **Activate only one version.** The minimal and complex versions change the same alerts, so with both active, the second one gets a payload the first already changed.
- Both versions handle single failures and digests, and work with Privacy Mode, where messages and submitted values are left out.
- Google Chat reads card text as HTML, so the complex version escapes `<`, `>`, and `&` in form titles, labels, and messages. Without that, a title like "Contact <Co>" would lose "<Co>".
- The complex version shows at most 10 fields and cuts each message at 300 characters, and says how many fields it left out, so a long alert stays readable.
- Google Chat rejects empty text in a card, so a field without a message shows "(no message)", or "(hidden by Privacy Mode)" when Privacy Mode is on.
- Validation Alerts still adds its `Idempotency-Key` header to every request.

## Resources

- [Webhook payload](https://github.com/chrishajer/gravityformsvalidationalerts#webhook-payload): what Validation Alerts sends, which these snippets reshape.
- [`gform_validationalerts_webhook_payload`](https://github.com/chrishajer/gravityformsvalidationalerts#gform_validationalerts_webhook_payload): the Validation Alerts filter these snippets use.
- [Google Chat: Send messages with incoming webhooks](https://developers.google.com/workspace/chat/quickstart/webhooks)
- [Google Chat: Cards](https://developers.google.com/workspace/chat/api/reference/rest/v1/cards)
