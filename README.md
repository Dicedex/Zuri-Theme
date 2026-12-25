# Zuri-Theme (ZLG Holdings)

Production-ready, modular WordPress theme for **ZLG Holdings** (`Zuri Kids`, `Zuri Luxe`, `Zuri Rose`, and `ZSS Shuttle`), built in the style of **Astra / Kadence** with full **Elementor**, **WPForms**, **Customizer**, and **Git Updater** support.

## Features
- **9 Complete Pages:** `Home`, `Zuri Kids`, `Zuri Luxe`, `Zuri Rose`, `ZSS`, `About`, `Contact`, `Terms & Conditions`, and `Privacy Policy` (+ `search.php`, `single.php`, `page.php`, `404.php`, and `Elementor Full Width`).
- **Compiled Local Tailwind CSS** (`assets/css/tailwind.min.css`) wired to CSS custom properties (including RGB triplets for opacity modifiers) so Customizer color & font changes apply live without the runtime Play CDN.
- **Full Customizer Control** (`Appearance → Customize`): Global Colors, Typography, Container Width, SEO/OG fallback, Header/Logo/Tagline/CTA, Footer, Contact Details, Floating WhatsApp Button, Social Links (`Instagram`, `Facebook`, `TikTok`, `LinkedIn`), Home Page Sections, and Division/Company Pages.
- **Starter Setup Hub** (`Appearance → Zuri Theme Setup`): One-click import of **17 images into the Media Library**, **4 real WordPress menus**, **6 WPForms forms**, **9 pages**, and **editable Elementor layouts** (with real attachment IDs).
- **WPForms Integration:** Auto-creates all 6 forms with notifications, honeypot/antispam, and Gold/Obsidian styling — and falls back cleanly to built-in AJAX forms (`ZLG Inquiries`) if WPForms isn't active.
- **Mobile-Friendly Favicon & Open Graph Fallback:** Crisp inline SVG monogram favicon, `theme-color`, and OG/Twitter tags (automatically disabled when Yoast, Rank Math, AIOSEO, or SEOPress is active).
- **Floating WhatsApp Chat Button & Back-to-Top Button** (automatically hidden inside Elementor editor preview).
- **Automated Releases via GitHub Actions** (`.github/workflows/auto-release.yml`) for one-click updates via **Git Updater**.

## Initial Setup on WordPress
1. Install and activate **Git Updater** (https://git-updater.com/).
2. *(If repo is private)* Add a GitHub Personal Access Token under **Settings → Git Updater → GitHub**.
3. Under **Settings → Git Updater → Install Theme**, install `https://github.com/Dicedex/Zuri-Theme` (branch `main`, host `GitHub`) and activate it.
4. *(Recommended)* Install **WPForms Lite**, **WP Mail SMTP**, and **Elementor**.
5. Open **Appearance → Zuri Theme Setup** and click **Run Full Starter Setup**.
6. Customize colors, contact details, social links, logo, images, and copy from **Appearance → Customize**, **Media Library**, **Menus**, **WPForms**, and **Edit with Elementor**.

## Rebuilding Tailwind CSS Locally (Optional)
The compiled `assets/css/tailwind.min.css` is already committed and ready for WordPress. If you add new Tailwind utility classes to templates:
```bash
npm install
npm run build:css
```

## Automated Version Updates
Pushing theme changes to `main` automatically bumps the version in `style.css` and `functions.php`, commits with `[skip ci]`, tags `vX.Y.Z`, builds a clean `Zuri-Theme.zip`, and publishes a GitHub Release:
- Normal commit → **patch** (`1.2.0 → 1.2.1`)
- `[minor]` or `feat:` → **minor** (`1.2.0 → 1.3.0`)
- `[major]` or `BREAKING CHANGE:` → **major** (`1.2.0 → 2.0.0`)
- Docs/dev-only files (`README.md`, `.gitignore`, `.gitattributes`, `.github/**`, `index.html`) are ignored.
- Ensure **Settings → Actions → General → Workflow permissions** is set to **Read and write permissions**.
