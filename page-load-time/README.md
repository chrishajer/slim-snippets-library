# Page load time

Shows how long the current page took to load in the visitor's browser, for example "⚡️ 1.234s". Put it anywhere with the `[slim_load_time]` shortcode, show it as a small label in a corner of every page, or add it to the admin toolbar.

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Performance, Shortcode, Toolbar |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

The time comes from the browser's [Navigation Timing API](https://developer.mozilla.org/en-US/docs/Web/API/PerformanceNavigationTiming): from the moment the browser started loading the page until the point you choose (everything loaded, the HTML ready, or the first byte from the server). It includes the network, the server, and, for a full load, every image, script and stylesheet. It's what the visitor waited for, not how long WordPress took to build the page. A page served from a cache shows the cached page's load time.

Out of the box, only administrators see it. Everyone else gets neither the label nor the script.

## Files

- [`snippet.php`](snippet.php): the code. The JSON file has the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`page-load-time.slim-snippets.json`](page-load-time.slim-snippets.json): the file to import. Open it and click **Download raw file**.

## Import

1. Download `page-load-time.slim-snippets.json`.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Optional: change the settings (below).
4. Go to **Snippets**, and activate **Page load time** with its on/off toggle.
5. Add `[slim_load_time]` where you want the time to appear, or turn on `badge` or `toolbar`.

## Settings

Edit the snippet, and update the Configuration section at the bottom of the code. Values the snippet doesn't recognize fall back to the default.

| Setting | Default | What it does |
|---|---|---|
| `show_to` | `'manage_options'` | Who sees the time: `'everyone'`, `'logged_in'`, or a capability. `'manage_options'` means administrators. |
| `badge` | `false` | `true` shows a small fixed label on every front-end page, without a shortcode. |
| `corner` | `'bottom-right'` | Where the badge sits: `'bottom-right'`, `'bottom-left'`, `'top-right'` or `'top-left'`. Top corners move down below the admin toolbar when it's showing. |
| `toolbar` | `false` | `true` adds the time to the admin toolbar on front-end pages. |
| `metric` | `'load'` | What to time, up to: `'load'` (everything loaded), `'dom'` (the HTML is read and ready, before images finish), or `'ttfb'` (the first byte from the server). |
| `unit` | `'s'` | `'s'` for seconds (`1.234s`) or `'ms'` for milliseconds (`1234ms`). |
| `decimals` | `3` | Decimal places for seconds, 0 to 6. |
| `prefix` | `'⚡️ '` | Text before the number. Use `''` for none. |
| `style` | a small grey monospace label | Inline CSS for the label. Use `''` to style the `.slim-load-time` class in your theme's CSS instead. |

## Notes

- The default grey, `#767676`, is the lightest grey with a contrast ratio of at least 4.5:1 (WCAG 2.2 AA) on white. If your background is darker, pick a color that still meets 4.5:1 on it.
- The badge has a white background, so it stays readable over any content.
- You can use the shortcode more than once on a page. Every label shows the same time.
- The script only loads on pages that show the time, for visitors allowed to see it.
- The toolbar item keeps the toolbar's own look, so the `style` setting doesn't apply to it. It only appears on front-end pages.
- Browsers without the Navigation Timing API leave the label empty.

## Resources

- [`PerformanceNavigationTiming`](https://developer.mozilla.org/en-US/docs/Web/API/PerformanceNavigationTiming) on MDN: `loadEventEnd`, `domContentLoadedEventEnd` and `responseStart`, the three values this snippet reads.
- [`wp_print_inline_script_tag()`](https://developer.wordpress.org/reference/functions/wp_print_inline_script_tag/): prints the script, so plugins that add a Content Security Policy nonce to scripts can add it to this one too.
