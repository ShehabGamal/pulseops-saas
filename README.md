# PulseOps — AI Infrastructure & Cloud Cost Telemetry SaaS WordPress Theme + Custom Elementor Widgets

[![Launch Live WordPress Demo](https://img.shields.io/badge/Live_Demo-WordPress_Playground-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/pulseops-saas/main/blueprint.json)
![WordPress](https://img.shields.io/badge/WordPress-6.7+-21759B?style=flat-square&logo=wordpress)
![Elementor](https://img.shields.io/badge/Elementor-Custom_Widgets-92003B?style=flat-square&logo=elementor)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![Vanilla JS](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript)

> **Live Interactive WordPress Demo ($0 Zero-Install via WordPress Playground):**  
> [**Launch PulseOps SaaS in WordPress Playground →**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/pulseops-saas/main/blueprint.json)

---

## Executive Overview

**PulseOps** is a high-converting dark-mode **B2B SaaS WordPress Theme and Custom Elementor Widget Plugin** engineered for an AI Infrastructure & Kubernetes Cloud Cost Telemetry platform.

This project bridges **bespoke semantic WordPress theme development** with **custom Elementor widget engineering (`\Elementor\Widget_Base`)**, empowering marketing teams to compose visual landing pages in Elementor while maintaining sub-second performance, interactive FinOps ROI calculators, and glassmorphic design token consistency.

---

## Key WordPress & Elementor Engineering Highlights

- **Custom Elementor Widget Plugin (`portfolio-elementor-widgets`):**
  - Registers a dedicated **`Portfolio Custom Widgets`** category (`elementor/elements/categories_registered`) and custom PHP widgets extending `\Elementor\Widget_Base` (`elementor/widgets/register`).
  - **`Portfolio_PulseOps_Metric_Widget` (`class-pulseops-metric-widget.php`):** Provides live Elementor editor controls (`Controls_Manager::TEXT`, `Controls_Manager::URL`) for telemetry badges, KPI percentages, descriptions, and CTA buttons with strict output escaping (`esc_html`, `esc_url`).
- **Full Elementor Theme Builder Integration:**
  - Declares `add_theme_support( 'elementor' )`, registers all core Elementor Theme Builder locations (`elementor/theme/register_locations`), and includes an `Elementor Full Width` canvas template (`template-elementor.php`).
- **Interactive FinOps Cloud Savings & ROI Estimator (`assets/app.js`):**
  - Real-time Kubernetes node & monthly cloud spend calculator computing projected annual savings, wasted idle compute, and payback period without external library bloat.
- **Dynamic SaaS Conversion Architecture:**
  - Interactive feature tab switcher (eBPF Kernel Telemetry, Autonomous Spot Orchestration, GPU Rightsizing, SOC2 Guardrails), monthly/annual billing toggle with 20% discount calculation, and accessible keyboard-navigable FAQ accordions.

---

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **CMS & Page Builder** | WordPress 6.7+, Elementor Page Builder |
| **Backend Engineering** | PHP 8.2, Elementor Widget API (`\Elementor\Widget_Base`, `Controls_Manager`), Theme Builder Locations API |
| **Frontend Architecture** | Semantic HTML5, Modern CSS3 (Glassmorphism, CSS Grid/Flexbox, Custom Variables), Vanilla ES6+ JavaScript |
| **Cloud / Demo Runtime** | WordPress Playground Blueprint (`git:directory` sparse checkout + automated Elementor provisioning) |

---

## Repository Structure

```text
pulseops-saas/
├── blueprint.json                                     # WordPress Playground automated provisioning blueprint
├── README.md                                          # Project documentation
├── wp-content/
│   ├── plugins/
│   │   └── portfolio-elementor-widgets/
│   │       ├── portfolio-elementor-widgets.php        # Plugin bootstrap, Elementor category & widget registration
│   │       └── widgets/
│   │           ├── class-pulseops-metric-widget.php   # Custom PulseOps Telemetry Metric Card Elementor widget
│   │           └── class-vanguard-property-widget.php # Custom CPT Query Grid Elementor widget
│   └── themes/
│       └── pulseops-saas/
│           ├── style.css                              # WordPress theme header & metadata
│           ├── functions.php                          # Theme setup, asset enqueue & Elementor location registration
│           ├── header.php                             # Global header
│           ├── footer.php                             # Global footer
│           ├── front-page.php                         # SaaS landing page template
│           ├── page.php                               # Standard Gutenberg / Elementor page template
│           ├── template-elementor.php                 # Elementor Full Width page template
│           ├── index.php                              # Fallback template
│           └── assets/
│               ├── styles.css                         # Dark-mode glassmorphic SaaS design system
│               └── app.js                             # Interactive cloud cost ROI estimator, tabs, pricing toggle & FAQ
└── zips/
    ├── pulseops-saas-theme.zip                        # Installable WordPress theme package
    └── portfolio-elementor-widgets-plugin.zip         # Installable custom Elementor widgets plugin package
```

---

## Installation & Deployment

### 1. Instant Browser Demo (WordPress Playground)
Click the live blueprint link to boot WordPress 6.7 + PHP 8.2 + Elementor + the custom Elementor widgets plugin + the `pulseops-saas` theme in your browser:
- [**Launch Live Demo**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/pulseops-saas/main/blueprint.json)

### 2. Standard WordPress / LocalWP / Production Host
1. Install and activate **Elementor** from the WordPress Plugin Directory.
2. Upload and activate `zips/portfolio-elementor-widgets-plugin.zip` via **Plugins → Add New → Upload Plugin**.
3. Upload and activate `zips/pulseops-saas-theme.zip` via **Appearance → Themes → Add New → Upload Theme**.
