# Salione Category Menu for WooCommerce

A searchable category dialog for Persian and English storefronts. No external services or tracking. GPL-2.0-or-later. Experimental v0.1.0.

## Install on staging
With WooCommerce active and PHP 7.4+, upload the plugin ZIP under Plugins → Add New → Upload Plugin. Activate and insert `[salione_menu]` in a Shortcode block or Elementor Shortcode widget. Use a modern browser with native dialog support.

Nonempty product categories come from product_cat. Select a name to open its archive or the adjacent arrow to browse children. Search spans all levels and normalizes Arabic variants of Persian letters. The entire tree is embedded per instance. Measure page size before deploying large catalogs and purge page caches after taxonomy changes.

## Verification and contributions
Run python test.py with Playwright and Chromium installed. This tests browser behavior with sample data only. On staging verify archive URLs, hidden empty categories, header stacking, focus return, and updates after adding a product. For issues include browser, theme, WooCommerce version and minimal steps. Remove credentials and customer data.
