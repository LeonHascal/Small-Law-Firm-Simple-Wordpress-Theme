# JBCLaw Flexible WordPress Theme v2.0

A responsive, WCAG 2.1 AA–accessible WordPress theme featuring configurable light/dark color palettes, custom colors, Google Fonts pairings, header/footer layout presets, live search, breadcrumbs, per-page Static HTML/CSS mode, AI-crawler-blocking `robots.txt`, `humans.txt`, favicons, and Google Search JSON-LD structured data.

## Installation

1. Copy or zip this folder into `wp-content/themes/jbclaw.us.theme/`.
2. Activate **JBCLaw Flexible Theme** in **Appearance → Themes**.
3. Go to **Appearance → Customize → JBCLaw Theme Options** to configure palettes, fonts, header, footer, bottom bar, breadcrumbs, structured data, and custom CSS.
4. Optionally copy `robots.txt` and `humans.txt` to your web root. (The theme also injects AI-crawler blocking rules into WordPress's virtual `/robots.txt` and serves `/humans.txt` automatically.)

## Key Features

- **Color Palettes & Dark/Light Mode**: 4 light presets, 4 dark presets, full custom color overrides, optional header toggle button with `localStorage` persistence, and configurable default mode (`light`, `dark`, or `system`). No flash of unstyled theme on load.
- **Typography & Google Fonts**: 5 curated font pairings, system font option, or custom Google Font names for headings and body text, plus configurable base font size.
- **Header**: Choose between **Compact/Small** or **Full Large** header, optional **Sticky** mode, custom logo (`Site Identity`) or custom header image (`Header Image`), optional **Call to Action button** (text, URL, style, new tab), responsive navigation with mobile hamburger menu, and integrated live search.
- **Footer**: Choose **Simple Centered**, **Medium (Brand + 2 columns)**, or **Large Four-Column** footer, with an editable **Brand column** (custom heading, optional logo, description HTML, extra info, optional link) and a separate bottom bar with copyright notice (`{year}` and `{site}` tokens), Privacy Policy link, and Terms of Service link.
- **Sidebar & Main Body Card**: By default, the sidebar displays **only on single blog posts**. Toggle sidebar visibility for posts, pages, and archives in **Customize → Breadcrumbs & Body Options**, or override it per page/post in the editor meta box. Control the **Main Body Card** max width and vertical/horizontal padding directly from the Customizer (auto-scales down on small screens).
- **Static HTML/CSS Body Mode**: On any page or post, enable **Static HTML/CSS Mode** in the editor meta box and paste raw HTML & CSS to treat the main body as a standalone static page while keeping the theme's header and footer.
- **Breadcrumbs**: Automatically shown on all pages except the homepage (and disabled automatically in Static HTML/CSS Mode). Can also be toggled globally or per-page.
- **SEO & Files**:
  - JSON-LD structured data (`Organization`/`LegalService`/`LocalBusiness`, `WebSite` with `SearchAction`, `BreadcrumbList`, `WebPage`, `BlogPosting`)
  - `robots.txt` file + `robots_txt` filter blocking AI crawlers
  - `humans.txt` file + virtual `/humans.txt` route
  - Default SVG favicon + manifest included on every page (respects custom WordPress Site Icon)
- **Accessibility & UX**: Skip link, semantic landmarks, ARIA attributes, live announcements, keyboard navigation, `:focus-visible` outlines, `prefers-reduced-motion` support, responsive viewport meta tag, custom 404 page, and instant live search.
