# Validation Alerts: Discord

Formats [Gravity Forms Validation Alerts](https://github.com/chrishajer/gravityformsvalidationalerts) webhooks for Discord. Validation Alerts posts its own JSON to the webhook URL, and Discord rejects it with a `400`, and the alert is lost. These snippets turn each alert into a Discord message. There are two versions: pick the one you want.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Gravity Forms, Validation Alerts, Webhooks, Discord |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity Forms 3.3.0, Validation Alerts 0.1.0-alpha.1, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

| Version | What Discord shows |
|---|---|
| Minimal | A short message: the form and its ID, then each failed field with its message. A digest shows the number of failures. |
| Complex | An embed: a red title for a failure or an amber one for a digest, linked to the form's editor, a field for each failed form field with its message, the page it was submitted from, and the **submitted values** you opted in to on the form's settings. A digest shows its time period in each reader's own timezone. |

## Files

- [`snippet-minimal.php`](snippet-minimal.php) and [`snippet-complex.php`](snippet-complex.php): the code. The JSON files have the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`validation-alerts-discord-minimal.slim-snippets.json`](validation-alerts-discord-minimal.slim-snippets.json) and [`validation-alerts-discord-complex.slim-snippets.json`](validation-alerts-discord-complex.slim-snippets.json): the files to import. Open one and click **Download raw file**.

## Set up Discord

In Discord, open the channel's settings, go to **Integrations > Webhooks**, create a webhook, and click **Copy Webhook URL**. It looks like `https://discord.com/api/webhooks/…` (older ones start with `https://discordapp.com/`; both work).

## Import

1. Download the JSON file for the version you want.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Validation Alerts: Discord (minimal)** or **Validation Alerts: Discord (complex)** with its on/off toggle.
4. Go to **Forms > Settings > Validation Alerts**. Under **Webhook Alerts**, check **Send webhook alerts**, paste your Discord URL into **Default Webhook URL**, and save.
5. Click **Send Test Webhook** to see the message in Discord.

## Without Slim Snippets

You don't need Slim Snippets. The code is plain PHP: copy [`snippet-minimal.php`](snippet-minimal.php) or [`snippet-complex.php`](snippet-complex.php) into the Code Snippets plugin, a custom functionality plugin, or your theme's `functions.php`. Leave out the opening `<?php` line when you paste into a snippets plugin or into a file that already starts with one. Then follow steps 4 and 5 above.

## Notes

- Both versions only change alerts sent to a Discord webhook URL, so alerts to other services, or to Zapier, Make, or your own endpoint, are left alone. Forms with their own webhook URL (**Override default webhook URL** in the form's settings) can point at different services, and snippets for different services can run side by side.
- **Activate only one version.** The minimal and complex versions change the same alerts, so with both active, the second one gets a payload the first already changed.
- Both versions handle single failures and digests, and work with Privacy Mode, where messages and submitted values are left out.
- **Personal data:** the complex version sends the submitted values you opted in to on the form's settings, which can include names, emails, or anything else visitors typed. Use it only with a private channel, or remove its "submitted values" loop.
- Discord allows 25 fields and 6,000 characters in one embed. When a long alert doesn't fit, the complex version leaves out the fields that don't fit and says how many in the description. A minimal message can be 2,000 characters, so the minimal version lists the fields that fit and then says how many more there are.
- Validation Alerts still adds its `Idempotency-Key` header to every request.

## Resources

- [Webhook payload](https://github.com/chrishajer/gravityformsvalidationalerts#webhook-payload): what Validation Alerts sends, which these snippets reshape.
- [`gform_validationalerts_webhook_payload`](https://github.com/chrishajer/gravityformsvalidationalerts#gform_validationalerts_webhook_payload): the Validation Alerts filter these snippets use.
- [Discord: Intro to webhooks](https://support.discord.com/hc/en-us/articles/228383668-Intro-to-Webhooks)
- [Discord: Embed object and limits](https://discord.com/developers/docs/resources/message#embed-object)
