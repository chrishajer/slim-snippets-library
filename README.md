# Slim Snippets Library

Ready-made snippets for [Slim Snippets](https://github.com/chrishajer/slim-snippets), the lean code snippets plugin for WordPress. Each snippet has a folder with a description, its code, and a JSON file to import.

## Snippets

| Snippet | Type | Description |
|---|---|---|
| [Code editor dark mode](code-editor-dark-mode/) | CSS: admin | Dark theme for the Slim Snippets code editor, with WCAG 2.2 AA contrast. |
| [Gravity Forms page name merge tags](page-name-merge-tags/) | PHP: everywhere | `{source_page_name}` and `{current_page_name}` for multi-page forms, for Google Analytics pagination events. |
| [Gravity SMTP custom source icon](gravity-smtp-source-icon/) | PHP: everywhere | Your own icon for one email source in the Gravity SMTP digest and Dashboard, in place of the plug icon. |
| [Page load time](page-load-time/) | PHP: everywhere | How long the page took to load in the visitor's browser, in a shortcode, a corner badge or the admin toolbar. |
| [Validation Alerts: Discord](validation-alerts-discord/) | PHP: everywhere | Gravity Forms Validation Alerts webhooks as a Discord message or embed, in two versions. |
| [Validation Alerts: Google Chat](validation-alerts-google-chat/) | PHP: everywhere | Gravity Forms Validation Alerts webhooks as a Google Chat message or card, in two versions. |
| [Validation Alerts: Microsoft Teams](validation-alerts-microsoft-teams/) | PHP: everywhere | Gravity Forms Validation Alerts webhooks as a Microsoft Teams Adaptive Card, in two versions. |
| [Validation Alerts: ntfy](validation-alerts-ntfy/) | PHP: everywhere | Gravity Forms Validation Alerts webhooks as an ntfy push notification, in two versions. |
| [Validation Alerts: Slack](validation-alerts-slack/) | PHP: everywhere | Gravity Forms Validation Alerts webhooks as a Slack message or Block Kit message, in two versions. |

## Import a snippet

1. Open the snippet's folder and read its code. Snippets run on your site, so know what one does before you activate it.
2. Open its `.slim-snippets.json` file and click **Download raw file**.
3. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. You can import several files at once.

Imported snippets are inactive unless you choose another status on the Import screen, and run-once snippets never run on import. Every file in this library is also marked inactive, so even **Keep the status from the file** imports it inactive.

## Updated snippets

When a snippet changes, its README gets an **Updated** line that says what changed. Importing the new file adds a second copy next to your old one, because the code differs. Activate the new copy, then trash the old one.
