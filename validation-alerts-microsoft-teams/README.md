# Validation Alerts: Microsoft Teams

Formats [Gravity Forms Validation Alerts](https://github.com/chrishajer/gravityformsvalidationalerts) webhooks for Microsoft Teams. Validation Alerts posts its own JSON to the webhook URL, and Teams doesn't accept it. These snippets turn each alert into a Microsoft Teams message. There are two versions: pick the one you want.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Gravity Forms, Validation Alerts, Webhooks, Microsoft Teams |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity Forms 3.3.0, Validation Alerts 0.1.0-alpha.1, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

| Version | What Microsoft Teams shows |
|---|---|
| Minimal | A one-line Adaptive Card: the form, then the labels of the fields that failed. A digest shows the number of failures. |
| Complex | An Adaptive Card: a colored title (red for a failure, amber for a digest), a line with the page, context, and time (in each reader's timezone), a list of the failed fields with their messages (up to 10 fields, messages cut at 300 characters) and the page it was submitted from, and an **Edit form** button. |

## Files

- [`snippet-minimal.php`](snippet-minimal.php) and [`snippet-complex.php`](snippet-complex.php): the code. The JSON files have the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`validation-alerts-microsoft-teams-minimal.slim-snippets.json`](validation-alerts-microsoft-teams-minimal.slim-snippets.json) and [`validation-alerts-microsoft-teams-complex.slim-snippets.json`](validation-alerts-microsoft-teams-complex.slim-snippets.json): the files to import. Open one and click **Download raw file**.

## Set up Microsoft Teams

Microsoft is retiring Office 365 connectors in Teams, so create the webhook with the **Workflows** app, using the template **Send webhook alerts to a channel**, and copy the URL it gives you. It contains `/workflows/`.

## Import

1. Download the JSON file for the version you want.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Validation Alerts: Microsoft Teams (minimal)** or **Validation Alerts: Microsoft Teams (complex)** with its on/off toggle.
4. Go to **Forms > Settings > Validation Alerts**. Under **Webhook Alerts**, check **Send webhook alerts**, paste your Microsoft Teams URL into **Default Webhook URL**, and save.
5. Click **Send Test Webhook** to see the message in Microsoft Teams.

## Without Slim Snippets

You don't need Slim Snippets. The code is plain PHP: copy [`snippet-minimal.php`](snippet-minimal.php) or [`snippet-complex.php`](snippet-complex.php) into the Code Snippets plugin, a custom functionality plugin, or your theme's `functions.php`. Leave out the opening `<?php` line when you paste into a snippets plugin or into a file that already starts with one. Then follow steps 4 and 5 above.

## Notes

- Both versions only change alerts sent to a Microsoft Teams webhook URL, so alerts to other services, or to Zapier, Make, or your own endpoint, are left alone. Forms with their own webhook URL (**Override default webhook URL** in the form's settings) can point at different services, and snippets for different services can run side by side.
- **Activate only one version.** The minimal and complex versions change the same alerts, so with both active, the second one gets a payload the first already changed.
- Both versions handle single failures and digests, and work with Privacy Mode, where messages and submitted values are left out.
- The complex version shows times with the Adaptive Card `{{DATE()}}` and `{{TIME()}}` functions, so each reader sees their own timezone, and a digest says how many failures weren't recorded when its queue was full.
- The complex version shows at most 10 fields and cuts each message at 300 characters, and says how many fields it left out, so a long alert stays readable.
- The snippets match any URL that contains `/workflows/`. If another webhook you use also has `/workflows/` in its URL, make the check in the snippet more specific, for example with your workflow's host.
- Validation Alerts still adds its `Idempotency-Key` header to every request.

## Resources

- [Webhook payload](https://github.com/chrishajer/gravityformsvalidationalerts#webhook-payload): what Validation Alerts sends, which these snippets reshape.
- [`gform_validationalerts_webhook_payload`](https://github.com/chrishajer/gravityformsvalidationalerts#gform_validationalerts_webhook_payload): the Validation Alerts filter these snippets use.
- [Microsoft: Create incoming webhooks with Workflows](https://support.microsoft.com/en-us/office/create-incoming-webhooks-with-workflows-for-microsoft-teams-8ae491c7-0394-4861-ba59-055e33f75498)
- [Adaptive Cards](https://adaptivecards.io/)
