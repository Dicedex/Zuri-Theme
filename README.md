# Zuri-Theme (ZGL Holdings)

WordPress theme for **ZGL Holdings** (`Zuri Kids`, `Zuri Luxe`, `Zuri Rose`, and `ZSS Shuttle`), with Elementor compatibility, AJAX booking forms, and automated updates via **Git Updater** from GitHub.

## Initial Setup on WordPress (One Time)

1. Install and activate the **Git Updater** plugin on your WordPress site (download from https://git-updater.com/).
2. *(Only if this repository is private)* Go to **Settings → Git Updater → GitHub** and paste a GitHub Personal Access Token with read access to `Dicedex/Zuri-Theme`.
3. Go to **Settings → Git Updater → Install Theme**:
   - **Theme URI:** `https://github.com/Dicedex/Zuri-Theme`
   - **Branch:** `main`
   - **Remote Repository Host:** `GitHub`
4. Click **Install Theme**, then activate **Zuri-Theme** under **Appearance → Themes**.
   - On activation, the theme automatically creates the 9 ZGL pages and sets **Home** as the static front page (if one is not already set).

*(If you already installed Zuri-Theme via ZIP, simply install & configure Git Updater — it detects the `GitHub Theme URI` header in `style.css` automatically.)*

## How to Push Future Updates

1. Make your code changes locally.
2. Bump the version in **both** places:
   - `Version:` in `style.css`
   - `ZURI_THEME_VERSION` in `functions.php`
3. Commit and push to `main`:
   ```bash
   git add .
   git commit -m "Describe your update"
   git push origin main
   ```
4. *(Recommended)* Create a matching Git tag/release on GitHub (e.g. `v1.1.2`):
   ```bash
   git tag v1.1.2
   git push origin v1.1.2
   ```
5. In WordPress Admin, go to **Dashboard → Updates** (or **Appearance → Themes**) and click **Update** — Git Updater pulls the latest version directly from GitHub.

## Elementor Form Shortcodes

Drop a **Shortcode** widget inside any Elementor page to embed the AJAX booking forms (submissions save to **ZGL Inquiries** in WP Admin and trigger email notifications):

- `[zgl_form type="home"]` — General Inquiry
- `[zgl_form type="kids"]` — Zuri Kids Booking
- `[zgl_form type="luxe"]` — Zuri Luxe Consultation
- `[zgl_form type="rose"]` — Zuri Rose Order/Quote
- `[zgl_form type="zss"]` — ZSS Shuttle Booking
- `[zgl_form type="contact"]` — Contact Us Form
