# COSW 240 Stylesheet Selector

A simple plugin that lets editors choose a predefined stylesheet for each artist page, so every artist can have a distinct look without changing the theme or writing code.

**Type:** Plugin
**Author:** Lauren A. Ball
**Course:** COSW 240

## Overview

Marketing managers often need to give individual pages a unique presentation. Changing the theme affects the whole site, and writing custom CSS is out of reach for most editors. The Stylesheet Selector plugin adds a style dropdown to each artist page. The editor picks a style, and the plugin loads only that stylesheet on the front end.

## Current Status

- Registration milestone complete: the plugin installs and activates in WordPress.
- The final feature (ACF field, stylesheet loading, and the three styles) is not implemented yet.

## Installation

1. Upload the project ZIP through Plugins > Add New > Upload Plugin.
2. Install and activate "Stylesheet Selector".

## Features

- Uses an ACF Select field ("Page Style") on the `artist` Custom Post Type
- Offers three predefined styles: Classic, Dark, and Bold
- Loads only the selected stylesheet on that artist's page
- Falls back to Classic if no style is chosen or the value is invalid
- Keeps content identical across styles: same CPT, same ACF fields, same template

## How It Will Work

### For the User

The editor opens an artist page, chooses a style from the "Page Style" dropdown in the sidebar, and clicks Update. On the front end, visitors see the same content presented in the chosen style.

### Behind the Scenes

- An ACF field group attaches a Select field named `artist_style` to the `artist` post type. Choices are `classic`, `dark`, and `bold`.
- The main PHP file hooks into `wp_enqueue_scripts`.
- The hook runs only on single artist pages, using `is_singular( 'artist' )`.
- `get_field( 'artist_style' )` reads the saved value.
- The value is checked against an allowlist. Anything invalid falls back to `classic`.
- `wp_enqueue_style()` loads only the matching file from the `styles/` folder.
- Each stylesheet uses CSS variables and a different layout, scoped to the `.artist-page` wrapper.

## Current File Structure

```
stylesheet-selector/
├── README.md                  Project plan and status
├── .gitignore                 Keeps local files, secrets, logs, and ZIPs out of Git
└── stylesheet-selector.php    Main plugin file: plugin header and ABSPATH guard only
```

## Planned File Structure

```
stylesheet-selector/
├── README.md
├── stylesheet-selector.php
└── styles/
    ├── classic.css
    ├── dark.css
    └── bold.css
```

## Project Milestones

- [x] Write the project plan in README.md
- [ ] Create the ACF field group (Select field on the artist post type)
- [x] Create the plugin file and activate it in WordPress
- [ ] Add the enqueue logic and confirm the correct file loads
- [ ] Build classic.css, dark.css, and bold.css
- [ ] Test all three styles, the fallback, and mobile layouts
- [ ] Commit and push the finished plugin

## Testing

- WordPress version tested: 7.1.5
- Plugin activates without errors: Yes, tested on a local practice site
- Clean install from ZIP on a second site: Pending
- Known issues: None

## Next Milestone

Create the ACF field group (Select field `artist_style` on the `artist` post type).

## Questions and Challenges

- How do I load only the selected stylesheet instead of all three?
- What does the allowlist protect against?
- What happens if ACF is deactivated?
- How different can the three styles look when the markup is identical?

## Resources

- [wp_enqueue_style()](https://developer.wordpress.org/reference/functions/wp_enqueue_style/)
- [wp_enqueue_scripts hook](https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/)
- [Including CSS and JavaScript](https://developer.wordpress.org/themes/basics/including-css-javascript/)
- [is_singular()](https://developer.wordpress.org/reference/functions/is_singular/)
- [ACF get_field()](https://www.advancedcustomfields.com/resources/get_field/)
- [plugin_dir_url()](https://developer.wordpress.org/reference/functions/plugin_dir_url/)
- [Plugin header requirements](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/)

The plugin header and `ABSPATH` guard in `stylesheet-selector.php` follow COSW 240 course starter code.
