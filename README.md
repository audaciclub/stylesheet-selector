# Stylesheet Selector

Stylesheet Selector is a WordPress plugin that adds a "Page Style" dropdown to each artist page. The editor chooses Classic, Dark or Bold, and the plugin loads only that stylesheet on the front end. Every artist can have a distinct look with the same content and no code. Built for COSW 240.

**Version:** 1.0.0

## Styles

| Style | Look |
|---|---|
| Classic (default) | The theme's normal look. No extra stylesheet loads. |
| Dark | Ink surface, light text, high-contrast chips and tabs. |
| Bold | Lime surface, red accent, oversized angled name, tilted tiles, hard offset shadows. |

## Requirements

- WordPress 6.3 or later
- The Audaci child theme with the `artist` custom post type (the plugin loads after the theme's `audaci-artist` stylesheet)
- Advanced Custom Fields (free version)

## Installation

1. Download the zip from the [v1.0.0 release](RELEASE-URL-HERE).
2. If the folder inside is named `stylesheet-selector-1.0.0`, rename it to `stylesheet-selector` and zip it again.
3. In WordPress, go to Plugins > Add New > Upload Plugin, upload the zip, and activate it.
4. Install and activate Advanced Custom Fields.
5. Go to ACF > Tools > Import Field Groups and upload `acf-field-group.json` from this repo.

## Usage

1. Edit any artist page.
2. In the sidebar, choose a style from the **Page Style** dropdown: Classic, Dark or Bold.
3. Click Update. Visitors now see that style.

**Classic is the default.** If no style is chosen, the value is invalid, or ACF is deactivated, the page uses Classic: the theme's normal look, with no extra stylesheet loaded.

## How it works

- Runs only on single artist pages (`is_singular( 'artist' )`).
- Reads the `artist_style` ACF field and checks it against an allowlist (`classic`, `dark`, `bold`).
- Loads only the matching file from `styles/`. Each style changes color and shape through the theme's design tokens, so the markup and content stay identical.

## Screenshot

![An artist page in the Bold style](screenshots/bold.png)
[An artist page in the Bold style](screenshots/classic.png)
[An artist page in the Bold style](screenshots/dark.png)



## Author

Lauren A. Ball | [YOUR-SITE-URL](alexg274.sg-host.com/)