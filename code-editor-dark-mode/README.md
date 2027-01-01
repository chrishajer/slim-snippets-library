# Code editor dark mode

Applies a dark theme to the Slim Snippets code editor. Based on the Monokai color scheme, with accessibility improvements: every code color has a contrast ratio of at least 4.5:1 (WCAG 2.2 AA) on the background, the current line, and selected text.

| | |
|---|---|
| Type | CSS: admin (`admin-css`) |
| Tags | Accessibility, Code Editor, Dark Mode |
| Tested with | WordPress 7.2, Slim Snippets 1.9.0 |
| Updated | 2026-12-31: First version. |

The selectors target the Slim Snippets editor (`#slim-snippets-editor`), so the snippet changes nothing in other plugins.

## Files

- [`snippet.css`](snippet.css): the code.
- [`code-editor-dark-mode.slim-snippets.json`](code-editor-dark-mode.slim-snippets.json): the file to import. Open it and click **Download raw file**.

## Import

1. Download `code-editor-dark-mode.slim-snippets.json`.
2. In WordPress, go to **Snippets > Import / Export**, choose the file, and click **Import**. It imports inactive.
3. Go to **Snippets**, and activate **Code editor dark mode** with its on/off toggle.
