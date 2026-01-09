# Chess Mates Club WordPress Theme

A custom WordPress Full Site Editing (FSE) block theme for Chess Mates Club (chessmatespk.com).

## Overview

This is a modern block theme built for WordPress 6.x using the Full Site Editing paradigm. It uses block markup (Gutenberg blocks) for all templates and supports the Site Editor for customization.

## Theme Structure

```
chessmates-wordpress/
├── style.css              # Theme metadata and basic styles
├── theme.json             # Global settings, colors, typography, spacing
├── functions.php          # Theme setup and enqueues
├── templates/             # Page templates (block markup)
│   ├── index.html         # Default/archive template
│   ├── front-page.html    # Homepage template
│   ├── page.html          # Generic page template
│   ├── single.html        # Single post template
│   ├── page-about.html    # About page template
│   ├── page-events.html   # Events page template
│   ├── page-membership.html # Membership page template
│   └── page-contact.html  # Contact page template
├── parts/                 # Reusable template parts
│   ├── header.html        # Site header with navigation
│   └── footer.html        # Site footer with links/social
└── assets/
    └── css/
        └── custom.css     # Additional custom styles
```

## Color Palette

| Name       | Hex       | Usage                          |
|------------|-----------|--------------------------------|
| Navy       | #2D3E50   | Primary text, headings         |
| Teal       | #3DBFBF   | Primary accent, buttons        |
| Magenta    | #E84C8A   | Secondary accent, highlights   |
| Gold       | #F2B830   | Tertiary accent                |
| Cyan       | #4FC3E8   | Links, hover states            |
| Light Gray | #F7F8FA   | Background                     |
| White      | #FFFFFF   | Cards, content areas           |
| Dark Gray  | #4A5568   | Secondary text                 |

## Typography

- **Headings**: Poppins (Bold 600-700)
- **Body**: Inter (Regular 400, Medium 500)

Fonts are loaded from Google Fonts via theme.json fontFace declarations.

## Templates

### front-page.html (Homepage)
- Hero section with CTA buttons
- About snippet with stats
- Upcoming events section
- Call-to-action banner

### page-about.html
- Header cover with title
- Content area for page content
- Values section (Community, Excellence, Growth)

### page-events.html
- Header cover with title
- Content area for calendar/events
- Event types section (Online, OTB, Training)

### page-membership.html
- Header cover with title
- Content area for membership info
- Benefits section
- CTA to Playoff platform signup

### page-contact.html
- Header cover with title
- Two-column layout: contact info + form area
- Social media links

## Development

### Local Testing
1. Install in WordPress themes directory: `wp-content/themes/chessmates/`
2. Activate via Appearance → Themes
3. Use Site Editor to customize

### Making Changes
- Edit templates in `templates/` directory
- Edit template parts in `parts/` directory
- Modify colors/typography in `theme.json`
- Add custom CSS in `assets/css/custom.css`

### Block Markup
All templates use WordPress block markup format:
```html
<!-- wp:group {"backgroundColor":"white"} -->
<div class="wp-block-group has-white-background-color">
    <!-- wp:heading -->
    <h2>Title</h2>
    <!-- /wp:heading -->
</div>
<!-- /wp:group -->
```

## Deployment

### Server Location
- Server: 77.42.82.174
- WordPress path: `/var/www/html/wp-content/themes/chessmates/`
- Docker volume: `infra_wordpress_data`

### Deploy Commands
```bash
# Copy theme to server
scp -r . root@77.42.82.174:/tmp/chessmates-theme/

# SSH to server and copy to WordPress
ssh root@77.42.82.174
docker cp /tmp/chessmates-theme/. chessmatespk-wordpress:/var/www/html/wp-content/themes/chessmates/
docker exec chessmatespk-wordpress chown -R www-data:www-data /var/www/html/wp-content/themes/chessmates/
```

### Activate Theme
Via WP Admin: Appearance → Themes → Activate "Chess Mates Club"

Or via WP-CLI:
```bash
docker exec chessmatespk-wordpress wp theme activate chessmates --allow-root
```

## Related Resources

- Main project docs: See `/Users/alamsher/dev/chessmatespk/CLAUDE.md`
- WordPress site: https://chessmatespk.com
- Playoff platform: https://playoff.chessmatespk.com
- GitHub org: https://github.com/chessmatespk

## Pages to Create in WordPress

After activating the theme, create these pages and assign templates:

1. **Home** - Set as static front page (uses front-page.html automatically)
2. **About** - Use "About Page" template
3. **OTB Chess** - Use default "Page" template
4. **Online Chess** - Use default "Page" template
5. **Events** - Use "Events Page" template
6. **Membership** - Use "Membership Page" template
7. **Gallery** - Use default "Page" template
8. **Contact** - Use "Contact Page" template

## Recommended Plugins

- **The Events Calendar** - For events management
- **Contact Form 7** - For contact form on Contact page
- **Starter Templates** - For additional design patterns (optional)
