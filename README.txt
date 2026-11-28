=== SI Fast Importer — AI-Powered Bulk Product Importer for WooCommerce ===
Contributors: innovazioneweb
Tags: woocommerce, import products, ai generator, product management
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.4
Requires Plugins: woocommerce
WC requires at least: 5.0
WC tested up to: 9.0
Stable tag: 1.2.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Import 2000+ products into WooCommerce in seconds with AI generation. No CSV, no manual entry. Just search, click, and start selling.

== Description ==

**Adding products to WooCommerce one by one is killing your time.**

CSV imports break. Formatting gets mangled. Writing 1,000 product descriptions from scratch? That's weeks of work.

SI Fast Importer gives you 2,000+ ready-to-import products with AI-generated descriptions, excerpts, and metadata — in seconds.

### What you get

* **Instant product search** — Browse a database of 2,000+ pre-configured products. Search by keyword, category, or language.
* **One-click import** — Import any product directly into your WooCommerce store. No CSV files, no formatting, no headaches.
* **AI-powered generation** — Let AI write unique product descriptions, excerpts, and metadata. Works with OpenAI, Claude, Gemini, and OpenRouter.
* **Customizable settings** — Configure SKU prefixes, default stock status, categories, and more. All products import ready-to-sell.

### Benefits that save you money

* **Launch your store in days, not months** — 2,000+ products ready to import means you skip the most tedious part of building an e-commerce site.
* **No copywriting budget needed** — AI generates unique, SEO-friendly descriptions for every product. Zero writing cost.
* **No technical headaches** — If you can search and click, you can import products. No CSV structure to learn, no formatting rules to follow.

### Perfect for

* **Store owners** launching a new WooCommerce site who need inventory fast.
* **Agencies** building e-commerce stores for clients who don't want to spend weeks on product entry.
* **Dropshippers** and wholesalers who need to import large catalogs without manual work.

---

**Need custom product imports or bulk data migration?** Contact [Studio Immens](https://studioimmens.com) for enterprise solutions.

== External Services ==

This plugin connects to the following external services:

**Flash Products API (flashproducts.studioimmens.com)**
This plugin queries the Flash Products remote database to fetch ready-to-import WooCommerce products. The following data is sent with each search request: search keywords, selected language, category filter, pagination parameters. No personal user data is transmitted.
- Service provided by: Studio Immens
- Terms of Service: https://studioimmens.com/termini-e-condizioni
- Privacy Policy: https://studioimmens.com/privacy-policy/

**OpenAI API (api.openai.com)**
When the OpenAI provider is enabled and configured, the plugin sends product names and optional context descriptions to OpenAI's API to generate product descriptions, excerpts, and metadata. No personal user data is transmitted.
- Service provided by: OpenAI
- Terms of Service: https://openai.com/policies/terms-of-service
- Privacy Policy: https://openai.com/policies/privacy-policy

**Anthropic Claude API (api.anthropic.com)**
When the Claude provider is enabled and configured, the plugin sends product names and optional context descriptions to Anthropic's API to generate product descriptions, excerpts, and metadata. No personal user data is transmitted.
- Service provided by: Anthropic
- Terms of Service: https://www.anthropic.com/terms
- Privacy Policy: https://www.anthropic.com/privacy

**OpenRouter API (openrouter.ai)**
When the OpenRouter provider is enabled and configured, the plugin sends product names and optional context descriptions to OpenRouter's API to generate product descriptions, excerpts, and metadata using various AI models. No personal user data is transmitted.
- Service provided by: OpenRouter
- Terms of Service: https://openrouter.ai/terms
- Privacy Policy: https://openrouter.ai/privacy

**Google Gemini API (generativelanguage.googleapis.com)**
When the Gemini provider is enabled and configured, the plugin sends product names and optional context descriptions to Google's Gemini API to generate product descriptions, excerpts, and metadata. No personal user data is transmitted.
- Service provided by: Google
- Terms of Service: https://ai.google.dev/terms
- Privacy Policy: https://policies.google.com/privacy

== Installation ==

1. Upload the `si-fast-product-importer` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Configure your AI provider API key in the settings page if you wish to use the AI Generator.
4. Access Fast Product Importer from the sidebar menu to start importing.

== Frequently Asked Questions ==

= Does it require WooCommerce? =
Yes, this plugin is designed specifically for WooCommerce.

= How do I get an API key for AI generation? =
Each AI provider has its own signup process. You can get free or paid API keys from OpenAI, Anthropic, Google, or OpenRouter.

== Screenshots ==

1. The main product search and import interface.
2. AI Product Generator.
3. Plugin settings and logs.
4. Product detail view with inline editing capabilities.
5. AI Providers configuration settings.
6. Local database management tools.

== Changelog ==

= 1.2.6 =
* SECURITY: remote database links and the lead webhook now use wp_safe_remote_get() and wp_safe_remote_post(), blocking loopback and private network addresses (SSRF).
* SECURITY: settings are only saved for keys prefixed with sifp_. Previously any posted key was written to wp_options, including options owned by other plugins.
* SECURITY: the product image in the detail modal is built through the DOM instead of string concatenation, preventing attribute injection in the admin panel.
* SECURITY: the local database generator only runs under WP-CLI instead of executing on every include.

= 1.2.0 =
* Added WordPress.org SVN deploy automation via GitHub Actions.
* Updated plugin banner, icons, and screenshots for WordPress.org.
* Improved README.txt formatting and compatibility headers.

= 1.1.0 =
* Security hardening: CSRF protection and data sanitization.
* Improved AI generation logic.
* Added PSR-4 autoloading.
* General code cleanup and WordPress.org standards compliance.

= 1.0.0 =
* Initial release.
* Added AI Product Generation.
* Added Local JSON Database support.
* Full WPCS compliance and security hardening.

== Upgrade Notice ==

= 1.2.0 =
Automated SVN deployment and updated WordPress.org assets. Recommended update.

= 1.1.0 =
Important security and compliance update. All users should upgrade.
