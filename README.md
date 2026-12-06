# Retro 2-Col WordPress Theme (v1.1.0)

A lightweight, zero-Bootstrap, 100% English, traditional narrow two-column WordPress theme featuring a retro browser UI with a Firefox-style scrollable tab bar, Bunny Fonts CDN support, MathJax v3, Prism.js code highlighting, and 6 swappable visual skins.

## Key Features
- **Default Skin: 80s Memphis Pop** (`style.css`), plus 6 ready-to-swap skin stylesheets included in the theme root:
  - `style_Memphis_pop.css` — 80s Memphis Pop (default active `style.css`)
  - `style_mp_enamel.css` — 80s Memphis Pop + Hard-Edge Enamel Gloss & Zigzag / Halftone accents
  - `style_nasapunk.css` — Luminous NASA-punk / Constellation Aerospace (Michroma / Share Tech Mono / Barlow via Bunny Fonts)
  - `style_60.css` — Luminous 1960s Mid-Century Modern & Swiss International Typographic style (Syne / Jost / IBM Plex Mono via Bunny Fonts)
  - `style_60_space.css` — 1960s Space Age & Swinging London Mod Pop
  - `style_morandi_gray.css` — Original Soft Pastel / Morandi Gray browser skin
  - *To switch skins at any time, simply copy any `style_*.css` over `style.css`.*
- **Firefox-Style Scrollable Browser Tab Bar (Desktop & Mobile)**:
  1. **Home** (always pinned first)
  2. **Current Post Tab** (automatically appears immediately after `Home` when viewing a single post, truncated cleanly with full title on hover)
  3. **Pages** (automatically iterates published top-level WordPress Pages, e.g. `About`, switching in the current tab)
  4. **Archive** (fixed link to the built-in **Full Archive** index of all posts, categories, and tags)
  5. **Hyperlinks** (`Appearance -> Menus -> Top Browser Tabs (Hyperlinks)`; external URLs automatically open in `_blank` with `↗`)
  - **Smart Overflow Controls**: Tabs stay in a single horizontal browser tab strip across desktop and mobile (no mobile `MENU` dropdown). When tabs fit within the bar, the left/right scroll arrows stay hidden; once tabs overflow, the arrows appear automatically alongside touch swipe, mouse-wheel horizontal scrolling, subtle edge fades, and active-tab auto-focus.
- **Two-Column Narrow Sidebar**:
  - About Me profile card
  - Dynamic Widgets (or smart fallbacks: Researcher search, Recent Posts, Categories, Recent Comments, compact Archives with `View Full Archive` link)
  - Standalone **Blogroll** (Friend Links) powered by WordPress's classic **Links** manager or the `Sidebar Friend Links / Blogroll` menu location
  - **License / Custom HTML** block (renders **CC BY-NC-SA 4.0** by default, or any custom HTML in Customizer)
  - **Meta (Login / Logout)** block at the bottom
- **Privacy-Friendly Webfonts**: All webfont loading uses **Bunny Fonts CDN (`fonts.bunny.net`)** — zero Google Fonts requests.
- **Prism.js + MathJax v3**: Conditional Prism.js highlighting with retro code window chrome & Copy button, MathJax v3 for posts and comments, Markdown backtick code support in comments, and a built-in comment Syntax Guide.

## Installation
1. WordPress Admin -> **Appearance -> Themes -> Add New -> Upload Theme**.
2. Upload `retro-2-col-v2.zip` and click **Activate** (or replace the existing `retro-2-col` theme).
3. Go to **Appearance -> Customize -> Retro 2-Col Settings** to configure narrow width, browser titlebar, status bar, About Me bio, Blogroll, License / Custom HTML, Meta, Prism.js, MathJax v3, and Bunny Fonts.
