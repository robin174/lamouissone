# Lamouissone-redesign

Responsive WordPress theme for La Mouissone. Replaces the older `lamouissone` theme (JointsWP / Foundation 6).

- **No build step.** Edit `assets/css/main.css` and `assets/js/main.js` directly. Colours, fonts and spacing are variables at the top of the CSS.
- **Needs ACF Pro.** Field groups sync to `acf-json/` when saved in the admin. Commit those files.
- **Keep the file names** of `page-*.php` and the parts below. They are stored against pages in the database.
- **Analytics** (`inc/analytics.php`) only loads when `WP_ENVIRONMENT_TYPE` is `production`, which is the WordPress default.

## Templates

| File | Used for |
| --- | --- |
| `page-home.php` | Homepage |
| `page-template.php`, `page-area.php`, `single-*.php` | Building block pages, via `templates/layout-blocks.php` |
| `page-areas.php`, `page-news.php` | Listings |
| `index.php` | Archives and search |
| `templates/block-table--pricing.php`, `templates/block-video--360.php`, `templates/unit-guesthouse.php` | Parts chosen by name in the "Template Part" block |
