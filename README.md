# Retro Rounders WordPress Theme (v1.3.0)

A lightweight, zero-Bootstrap, 100% English, traditional narrow two-column WordPress theme combining:
- **Retro Browser Pastel UI** (`#FAF3DC` cream, `#9B9AC8` lavender, `#F6D28B` apricot, `#F5A9CB` pink, `#BEE089` lime, `#231F20` crisp borders)
- **Authentic Browser Tab Bar (Fixed Order)**:
  1. **Home** (always pinned first)
  2. **Pages** (automatically iterates all published top-level WordPress Pages, e.g. `About`, opening in the current tab)
  3. **Archive** (fixed link to the built-in **Full Archive** page showing all published posts grouped by year, all categories, and all tags — works automatically with zero manual page setup, or binds to a Page using the `Full Archive` template)
  4. **Hyperlinks** (iterates custom links assigned to `Appearance -> Menus -> Top Browser Tabs (Hyperlinks)`; external URLs automatically open in `_blank` with an `↗` indicator)
- **Classic Rounders Sidebar**:
  - About Me profile card
  - Dynamic Widgets (or smart Rounders fallbacks: Researcher search, Recent Posts, Categories, Recent Comments, compact monthly Archives with a `View Full Archive` link)
  - Standalone **Blogroll** (Friend Links) powered by WordPress's classic **Links** manager or the `Sidebar Friend Links / Blogroll` menu location
  - **License / Custom HTML** block at the bottom (renders a **CC BY-SA 4.0** badge by default, or any custom HTML entered in Customizer)
  - **Meta (Login / Logout)** block at the very bottom
- **Matched Dark Prism.js Theme** + **MathJax v3** + **English Comment Syntax Guide** (supports LaTeX and Markdown backtick code blocks in comments)
- **Unified Retro Back2Top** (mini browser window with live scroll progress fill)

## Installation & Setup
1. WordPress Admin -> **Appearance -> Themes -> Add New -> Upload Theme**.
2. Upload `retro-rounders-v5.zip` and activate / replace the current version.
3. **Top Hyperlinks**: Go to **Appearance -> Menus**, add your external links (e.g. `My GitHub`), and assign the menu to **Top Browser Tabs (Hyperlinks)** (`Home`, published Pages, and `Archive` are already handled automatically).
4. **Sidebar Blogroll**: Add friend links under **Links** in the WordPress admin sidebar, or assign a menu to **Sidebar Friend Links / Blogroll**.
5. **Customize**: Go to **Appearance -> Customize -> Retro Rounders Settings** to tweak narrow width, browser title, status text, About Me bio, Blogroll title, Custom HTML / License block, Meta (Login / Logout) block, Prism.js, MathJax v3, and Google Fonts.
