# Gravity SMTP custom source icon

Shows your own icon next to one email source in the Gravity SMTP Email Activity Digest ("Top Sending Sources") and on the Gravity SMTP Dashboard (**SMTP > Dashboard**), in place of the generic plug icon. It can also replace an icon that ships with Gravity SMTP.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | email, Gravity SMTP, icon |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity SMTP 2.3.7 |
| Updated | 2026-12-31: First version. |

Gravity SMTP has no filter for these icons. It looks for `assets/images/plugin-icons/{source-slug}-92.png` in its own plugin folder and shows the plug icon when that file is missing. This snippet copies a PNG from your Media Library into that folder, and copies it again after each Gravity SMTP update, because an update replaces the plugin folder. It runs on admin page loads and just before Gravity SMTP builds the digest.

## Files

- [`snippet.php`](snippet.php): the code. The JSON file has the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`gravity-smtp-custom-source-icon.slim-snippets.json`](gravity-smtp-custom-source-icon.slim-snippets.json): the file to import. Open it and click **Download raw file**.
- [`example-source-icon.svg`](example-source-icon.svg) and [`my-custom-plugin-92.png`](my-custom-plugin-92.png): an example icon and the PNG made from it.

## Import

1. Download `gravity-smtp-custom-source-icon.slim-snippets.json`.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Set it up (below), then go to **Snippets** and activate **Gravity SMTP custom source icon** with its on/off toggle.

## Set it up

1. Go to **SMTP > Email Log**, open an email from the plugin, and copy its **Source**. Use the full name from the Email Log, because the digest cuts names longer than 15 characters ("Validation Aler…").
2. Upload a 92 × 92 PNG icon to **Media > Add New** (see [Make your icon](#make-your-icon)). Open it, and click **Copy URL to clipboard**.
3. Edit the snippet, and update the Configuration section at the bottom of the code:

| Setting | What to enter |
|---|---|
| `source_name` | Required. The source name from step 1. Capital letters and punctuation don't matter, but the words must match. |
| `icon_url` | Required. The URL from step 2. It must be a PNG in your Media Library. |

Gravity SMTP names the icon file after the source: it turns the name into a slug with `sanitize_title()` and adds `-92.png`. The snippet runs the same function, so the file name always matches. For example, "UpdraftPlus - Backup/Restore" becomes `updraftplus-backup-restore-92.png`.

## Notes

- Each `new GSMTP_Custom_Source_Icon( array( ... ) );` block handles one source. For more sources, add another block below the first one.
- WordPress must be able to write to `wp-content/plugins/gravitysmtp/assets/images/plugin-icons/`. If it can't, which happens on some managed hosts, the snippet does nothing and the plug icon stays.
- Turning off the snippet doesn't delete the copied icon. The next Gravity SMTP update removes it, or you can delete it from that folder yourself.
- Email clients load the icon from your site, so a local or password-protected site shows a broken image in a real inbox.

## Make your icon

The example icon follows the style of the icons that ship with Gravity SMTP: a full circle in a solid color with a simple white symbol.

| | |
|---|---|
| File you upload | PNG, 92 × 92 px, transparent corners. Gravity SMTP only looks for PNG files, and Gmail and Outlook don't show SVG images in email. |
| Design canvas | SVG with `viewBox="0 0 92 92"` |
| Shape | A circle that fills the canvas (`r="46"`), like the built-in icons |
| Symbol area | Keep the symbol inside the middle 52 × 52 units (about 20 to 72 on each axis) |
| Display size | 24 × 24 px in the digest. Use one bold, simple symbol, lines at least 5 units thick, and no more than one or two letters. |
| Contrast | At least 3:1 between the symbol and the circle. White on a medium or dark color works well. |
| File size | Under 10 KB |
| SVG content | No embedded images, linked fonts, or scripts. Convert any text to paths before you export. |

### Draw the SVG

- Free editors: [Inkscape](https://inkscape.org/), [Penpot](https://penpot.app/), and [Figma](https://www.figma.com/)
- Free icon sets for the symbol: [Dashicons](https://developer.wordpress.org/resource/dashicons/) (GPLv2+), [Lucide](https://lucide.dev/) (ISC), [Tabler Icons](https://tabler.io/icons) (MIT), [Heroicons](https://heroicons.com/) (MIT), and [Material Symbols](https://fonts.google.com/icons) (Apache 2.0)
- Clean up the SVG: [SVGOMG](https://jakearchibald.github.io/svgomg/)
- Want the plugin's own logo? Plugins on WordPress.org publish their icon at `https://ps.w.org/<plugin-slug>/assets/icon-256x256.png`. Scale it down to 92 × 92 for your own site. The logo belongs to the plugin's owner.

### Convert the SVG to a 92 × 92 PNG

- Inkscape: **File > Export**, PNG, width and height 92
- Figma or Penpot: make the frame 92 × 92, then export it as PNG at 1x
- librsvg: `rsvg-convert -w 92 -h 92 icon.svg -o icon-92.png`
- ImageMagick: `magick -background none -density 300 icon.svg -resize 92x92 icon-92.png`
- Online: [CloudConvert SVG to PNG](https://cloudconvert.com/svg-to-png), with the width and height set to 92

## Resources

- `gravitysmtp_cron_gravitysmtp_email_summary`: the Gravity SMTP action that builds and sends the digest.
- [`sanitize_title()`](https://developer.wordpress.org/reference/functions/sanitize_title/): the WordPress function Gravity SMTP and this snippet use to turn the source name into the icon's file name.
