# Gravity Forms page name merge tags

Adds two merge tags for multi-page Gravity Forms: `{source_page_name}`, the page the visitor just left, and `{current_page_name}`, the page they're going to. They're the named versions of Gravity Forms' [`{source_page_number}`](https://docs.gravityforms.com/source_page_number-merge-tag/) and [`{current_page_number}`](https://docs.gravityforms.com/current_page_number-merge-tag/), so a Google Analytics pagination report can show "Contact details" instead of "2".

| | |
|---|---|
| Type | PHP: everywhere (`global`) |
| Tags | Google Analytics, Gravity Forms, Merge Tags, Pagination |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0, Gravity Forms 3.3.0, Google Analytics Add-On 2.4.1, PHP 8.3 (syntax checked on PHP 7.4 to 8.5) |
| Updated | 2027-01-01: First version. |

The names come from the form's **Page Names** setting. In the form editor, click the **Start Paging** field at the top of the form to set them.

## Files

- [`snippet.php`](snippet.php): the code. The JSON file has the same code without the opening `<?php` tag, which Slim Snippets doesn't use.
- [`page-name-merge-tags.slim-snippets.json`](page-name-merge-tags.slim-snippets.json): the file to import. Open it and click **Download raw file**.

## Import

1. Download `page-name-merge-tags.slim-snippets.json`.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Gravity Forms page name merge tags** with its on/off toggle. There's nothing to configure.

## Use it with the Google Analytics Add-On

1. Open the form's **Settings > Google Analytics**. Under **Pagination Tracking**, check **Enable pagination tracking**.
2. Under **Event Parameters > Parameters**, enter a **Parameter Name**, such as `page_from`. For its **Parameter Value**, choose **Add Custom Value** and enter `{source_page_name}`.
3. Add a second parameter, such as `page_to`, with the custom value `{current_page_name}`.
4. Save the settings. Each page change now sends the page names.

## When the tags have a value

| Situation | `{source_page_name}` | `{current_page_name}` |
|---|---|---|
| The visitor clicks **Next** or **Previous** | The page they left | The page they land on |
| **Next** or **Previous** skips a page hidden by conditional logic | The page they left | The page they actually land on, not the hidden one |
| The visitor submits from the last page, including notifications and confirmations sent then | The last page | Empty, because there's no next page |
| Outside a form submission, such as resending a notification from the entry | Page 1 | Page 1 |
| A form with one page | Empty | Empty |

The page numbers come from the current form submission, so the tags are meant for the pagination event. Outside a page change, the names don't mean much.

## Notes

- Page names are escaped for HTML where Gravity Forms escapes other merge tags, so a name like "Extra & optional" is safe in HTML.
- The snippet uses the page numbers Gravity Forms already worked out for the page change. If they aren't available, it reads the same submitted form data Gravity Forms uses, including conditional logic on pages.
- The function is named `slim_page_name_merge_tags()`. Slim Snippets won't activate a second copy of the snippet, because the function would already exist.

## Resources

- [`gform_replace_merge_tags`](https://docs.gravityforms.com/gform_replace_merge_tags/): the filter that replaces the two tags.
- [`gform_post_paging`](https://docs.gravityforms.com/gform_post_paging/): the action the Google Analytics Add-On uses to send pagination events.
