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

## How to Push Future Updates (Automated)

This repository includes a GitHub Actions workflow (`.github/workflows/auto-release.yml`) that **automatically bumps the version, tags a release, and builds a clean `Zuri-Theme.zip`** whenever theme files are pushed to `main`.

1. Make your changes and push to `main`:
   ```bash
   git add .
   git commit -m "Describe your update"
   git push origin main
   ```
   - **Default (patch bump, e.g. `1.1.1 → 1.1.2`):** any normal commit message.
   - **Minor bump (e.g. `1.1.1 → 1.2.0`):** include `[minor]` or start the commit with `feat:`.
   - **Major bump (e.g. `1.1.1 → 2.0.0`):** include `[major]` or `BREAKING CHANGE:`.
   - **Docs-only changes** (`README.md`, `.gitignore`, `.gitattributes`, `.github/**`) are ignored and do **not** trigger a version bump.
   - You can also trigger a manual release (`patch`, `minor`, or `major`) from **GitHub → Actions → Auto Version & Release → Run workflow**.
2. Once the workflow finishes, it updates `Version:` in `style.css` and `ZURI_THEME_VERSION` in `functions.php`, tags `vX.Y.Z`, and attaches `Zuri-Theme.zip` to a new GitHub Release.
3. In WordPress Admin, go to **Dashboard → Updates** (or **Appearance → Themes**) and click **Update** — Git Updater pulls the latest version directly from GitHub.

*(One-time GitHub check: ensure **Settings → Actions → General → Workflow permissions** is set to **Read and write permissions**.)*

## Elementor Form Shortcodes

Drop a **Shortcode** widget inside any Elementor page to embed the AJAX booking forms (submissions save to **ZGL Inquiries** in WP Admin and trigger email notifications):

- `[zgl_form type="home"]` — General Inquiry
- `[zgl_form type="kids"]` — Zuri Kids Booking
- `[zgl_form type="luxe"]` — Zuri Luxe Consultation
- `[zgl_form type="rose"]` — Zuri Rose Order/Quote
- `[zgl_form type="zss"]` — ZSS Shuttle Booking
- `[zgl_form type="contact"]` — Contact Us Form
