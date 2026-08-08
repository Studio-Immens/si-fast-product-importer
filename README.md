# SI Fast Product Importer for WooCommerce

[![WordPress.org](https://img.shields.io/badge/WordPress.org-si--fast--product--importer-blue)](https://wordpress.org/plugins/si-fast-product-importer)
[![Version](https://img.shields.io/badge/version-1.2.0-blue)]()
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-brightgreen)]()
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple)]()
[![License](https://img.shields.io/badge/license-GPL_v2-green)](https://www.gnu.org/licenses/gpl-2.0.html)

> Import high-quality products into WooCommerce with AI-powered generation, one-click imports, and a vast pre-configured product database.

---

## 🔗 Links

- 📦 **WordPress.org:** [wordpress.org/plugins/si-fast-product-importer](https://wordpress.org/plugins/si-fast-product-importer)
- 🌐 **Studio Immens:** [studioimmens.com](https://studioimmens.com)
- 📄 **Terms:** [studioimmens.com/termini-e-condizioni](https://studioimmens.com/termini-e-condizioni)
- 🔒 **Privacy:** [studioimmens.com/privacy-policy](https://studioimmens.com/privacy-policy)
- 📖 **Documentazione:** [docs.studioimmens.com/si-fast-product-importer](https://docs.studioimmens.com/si-fast-product-importer/)

---

## Overview

SI Fast Product Importer allows WooCommerce store owners to rapidly expand their product catalog by importing high-quality, pre-configured items with just a few clicks. Combined with AI-powered product generation, it dramatically reduces the time needed to build a full e-commerce catalog.

---

## Features

### 🔍 Instant Product Search
- Search through a vast database of products from the Flash Products API
- Filter by category, language, and keywords
- Real-time results with pagination

### ⚡ One-Click Import
- Import products directly into your WooCommerce store with a single click
- Products include titles, descriptions, images, prices, and metadata
- Skip the manual product creation process entirely

### 🤖 AI Product Generator
- Generate unique product descriptions and details using AI
- Four AI providers supported:
  - **OpenAI** (GPT models)
  - **Anthropic Claude**
  - **Google Gemini**
  - **OpenRouter** (multi-model access)
- Customize AI prompts and output style
- Generate descriptions, excerpts, and metadata

### 📦 Local Demo Database
- Includes a local database of 2,000 products for testing
- No API key required for demo mode
- Perfect for evaluating the plugin before connecting to the full API

### ⚙️ Customizable Settings
- Configure SKU prefixes for imported products
- Set default stock quantities and status
- Customize import behavior and post-processing

### 🧹 Data Cleanup
- Built-in uninstall routine for clean data removal
- Manage imported product logs

---

## Installation

### Via WordPress.org
1. Go to **Plugins → Add New** in your WordPress admin
2. Search for "SI Fast Product Importer"
3. Click **Install Now** and then **Activate**

### Manual Installation
```bash
git clone https://github.com/Studio-Immens/si-fast-product-importer.git
```

1. Upload the `si-fast-product-importer` folder to `/wp-content/plugins/`
2. Activate the plugin
3. If using AI generation, go to **Fast Product Importer → Settings** and configure your AI provider API key
4. Access **Fast Product Importer** from the sidebar menu to start importing

---

## Usage

### Search and Import Products
1. Go to **Fast Product Importer** in the WordPress admin
2. Use the search bar to find products by keyword
3. Filter by category and language as needed
4. Click **Import** on any product to add it to your WooCommerce store

### Generate Products with AI
1. **Fast Product Importer → AI Generator**
2. Enter a product name and optional context
3. Select your AI provider (OpenAI, Claude, Gemini, or OpenRouter)
4. Click **Generate** — the AI creates a full product description
5. Review and import the generated product

### Configure Settings
1. **Fast Product Importer → Settings**
2. Set your SKU prefix (e.g., "FP-")
3. Configure default stock status and quantity
4. Add your AI provider API keys
5. Review import logs

---

## External Services

This plugin connects to the following external services:

| Service | Purpose | Data Sent |
|---------|---------|-----------|
| **Flash Products API** (`flashproducts.studioimmens.com`) | Product database queries | Search keywords, language, category, pagination |
| **OpenAI API** | AI product description generation | Product name, optional context |
| **Anthropic Claude API** | AI product description generation | Product name, optional context |
| **Google Gemini API** | AI product description generation | Product name, optional context |
| **OpenRouter API** | AI product description generation | Product name, optional context |

No personal user data is transmitted to any external service.

---

## Requirements

| Requirement | Minimum |
|-------------|---------|
| WordPress | 5.8+ |
| PHP | 7.4+ |
| WooCommerce | 5.0+ |

---

## Architecture

```
si-fast-product-importer/
├── si-fast-product-importer.php    # Bootstrap
├── includes/                        # Core logic
├── pages/                           # Admin pages
├── assets/                          # CSS/JS
├── functions.php                    # Helper functions
├── functions.js                     # Frontend logic
├── style.css                        # Admin styles
├── languages/                       # Translation-ready
└── uninstall.php                    # Cleanup on uninstall
```

---

## FAQ

**Does it require WooCommerce?**
Yes, this plugin is designed specifically for WooCommerce.

**How do I get an API key for AI generation?**
Each AI provider has its own signup process. You can get free or paid API keys from OpenAI, Anthropic, Google, or OpenRouter.

**Can I use it without AI generation?**
Yes. The product search and import features work without any AI API keys. The local demo database is also available for testing.

---

## License

GPL v2 or later — see [LICENSE](LICENSE).

---

Built by [Studio Immens](https://studioimmens.com) — WordPress & AI integration specialists.
