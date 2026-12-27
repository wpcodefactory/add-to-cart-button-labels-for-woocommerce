=== Add to Cart Button Text for WooCommerce: Labels by Role, Language & Product ===
Contributors: wpcodefactory, anbinder, karzin, omardabbas
Tags: add to cart, button text, button label, woocommerce, wholesale
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.1.1
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Change the words on the WooCommerce "Add to cart" button for any product, customer or language.

== Description ==

**Add to Cart Button Text for WooCommerce** changes the words on the "Add to cart" button: one label for the whole shop, or different labels for some products, product types, categories, tags, customer roles, chosen customers and languages.

### Free features ###

* **All products**: one label for every product page and one for shop and category pages.
* **Product types and conditions**: labels for simple, variable, external, grouped, bookable, subscription, bundle and composite products, and for products that are on sale, free, without a price, out of stock, on backorder or already in the cart.
* **Categories and tags**: a label for every product in the chosen categories or with the chosen tags.
* **One product**: a label set on the product's edit screen, in Quick Edit on the Products list, or with the WooCommerce product CSV import and export.
* **Roles and customers**: a label for wholesale customers or any other role, for chosen customers, and for visitors who are not logged in.
* **Product details in the label**: insert the price, regular price, saving in percent, product name, stock left or the customer's first name, for example `Buy now for [alg_wc_atcbl_product_price]`.
* **Preview**: pick a product and a visitor to see the label they get and which setting decided it.
* **Languages**: translate every label on one screen with WPML or Polylang.
* **AI on WPFactory AI credits**: suggest short labels from your product names, prices and stock, and fill empty translations. Nothing changes until you click Use or Save.

### Pro features ###

[Add to Cart Button Text for WooCommerce Pro](https://wpfactory.com/item/add-to-cart-button-labels-woocommerce/) adds **Rules**, which win over every other label:

* Labels that start and end on a date and time, or show on chosen days and hours.
* Labels by the visitor's country.
* Labels by cart total or number of items in the cart.
* A button that opens a link, in the same or a new tab, or asks for a quote by email.
* Button colour and an icon.
* A/B test of two labels, with adds to cart counted in your store.
* Export and import of all labels and rules, to copy them to another store.

### External services ###

This plugin can connect to **WPFactory AI** (https://wpfactory.com), a service run by WPFactory, to suggest button labels and translate labels. Nothing is sent until a site administrator connects the site on WPFactory > AI Credits and clicks an AI button.

* "Suggest labels" sends the store name, the site language, an optional tone, and for up to 12 products their name, type, price, sale state, stock state and category names.
* "Fill empty fields with AI" sends the store name, the target language and the label texts that are not translated yet.
* No customer or order data is sent.

WPFactory AI terms: https://wpfactory.com/terms-and-conditions/ and privacy policy: https://wpfactory.com/privacy-policy/

### More ###

* Works with the High-Performance Order Storage (HPOS) of WooCommerce.
* [Visit plugin site](https://wpfactory.com/item/add-to-cart-button-labels-woocommerce/).

== Frequently Asked Questions ==

= Where are the settings? =

In WordPress admin, open WPFactory > Add to Cart Labels. The old WooCommerce > Settings tab opens the new screen.

= Two labels match the same product. Which one shows? =

The one lower in the list on the Labels tab wins: All products, Product types, Categories, Tags, Products, Roles, Customers, then Pro rules. Use the Preview tab to see the label any product gets for any visitor.

= Can I hide the button or the price? =

No. This plugin changes the button's words (and, in Pro, where it goes and how it looks). It does not hide buttons or prices.

= Does it work with page caching? =

Labels by role, customer, cart or A/B test depend on the visitor. Pages served from a full page cache show the label of the visitor the page was cached for. Exclude logged-in visitors and the cart from the cache, as most caching plugins do by default.

= Is AI required? =

No. Every feature works without AI. AI buttons are only shown as "Turn on AI" until you connect your site.

== Installation ==

1. Upload the entire plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Open "WPFactory > Add to Cart Labels".

== Screenshots ==

1. Labels: one label for all products and the order in which labels win.
2. Product types: labels for each kind of product and condition, such as out of stock or already in the cart.
3. Roles: labels for wholesale customers and guests.
4. Preview: the label a product gets for a visitor, and which setting set it.
5. Languages: translate every label, by hand or with AI.
6. Pro rules: labels by date, country and cart, with a link, colour or A/B test.

== Changelog ==

= 3.1.1 - 27/12/2026 =
* Fix - "Product name" and "Stock left" insert buttons now show the name and the stock.
* Fix - Enter in a group or rule field saves, instead of asking to remove the group or rule.
* Fix - Translations of labels with "&" are saved.
* Fix - The "Free (price 0)" label also shows for prices entered as 0.00.
* Fix - The Price insert is empty on products with no price, instead of 0.00.

= 3.1.0 - 26/12/2026 =
* Dev - Admin screens in the WordPress look: white header bar, tabs grouped in two rows, cards, switches and a Save bar that stays in view.
* Dev - Documentation and Support links in the header.
* Dev - WPFactory Key Manager - Library updated (to v1.1.2).

= 3.0.0 - 22/12/2026 =
* New - One screen at WPFactory > Add to Cart Labels with a tab per label type. The old WooCommerce settings tab opens it.
* New - Preview: pick a product and a visitor to see the label they get and which setting decided it.
* New - Labels for out of stock and backorder products, and for bookable, subscription, bundle and composite products.
* New - Product labels in Quick Edit and in the WooCommerce product CSV import and export. The product box is always shown.
* New - Insert buttons for price, regular price, saving in percent, product name, stock left and customer first name.
* New - Languages tab: translate every label with WPML or Polylang, by hand or with AI.
* New - Suggest labels with AI (WPFactory AI credits). Nothing changes until you click Use.
* New - Pro: Rules by date and time, days and hours, country, cart total and items, with a link, new tab or quote email, colour, icon and A/B test.
* New - Pro: Export and import of all labels and rules.
* Improved - Customers: search customers by name or email instead of loading every user.
* Improved - Groups for categories, tags, roles and customers are added and removed in place.
* Fix - A matched group with an empty label no longer shows an empty button.
* Fix - The "Guest" choice in Customers now matches visitors who are not logged in.
* Fix - Labels in related products, upsells and product grids follow each product, not the page's product.
* Fix - Stores that had switched the plugin off before 2.3.2 keep their labels off, with a notice to turn them back on.
* Fix - [alg_wc_atcbl_user_name] shows the first name, and "Guest" for visitors who are not logged in.
* Fix - [alg_wc_atcbl_product_func] no longer accepts functions that could cause an error or show a product password.
* Dev - Requires WordPress 6.0.

= 2.3.2 - 11/12/2026 =
* Fix - PHP warnings fixed (when plugin settings load before the label sections are initialized).
* Dev - "General > Enable plugin" option removed.
* Tested up to: 7.2.

= 2.3.1 - 23/11/2026 =
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* WC tested up to: 11.3.

= 2.3.0 - 08/10/2026 =
* Dev - Nonces added.
* Dev - User capability checks added.
* Dev - Shortcodes - Output escaped.
* Dev - Shortcodes - `[alg_wc_atcbl_product_func]` - `alg_wc_add_to_cart_button_labels_shortcode_allowed_functions` filter added.
* Dev - The free plugin version can now handle an unlimited number of per category, per tag, per user, and per user role groups.
* Dev - The free plugin version can now handle a separate label for the "On sale" condition.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.3).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.7).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* WC tested up to: 11.1.
* Tested up to: 7.1.
* Requires PHP: 7.4.

= 2.2.6 - 24/05/2026 =
* Tested up to: 7.0.
* WC tested up to: 10.7.

= 2.2.5 - 10/09/2025 =
* WC tested up to: 10.1.

= 2.2.4 - 04/07/2025 =
* Fix - Translation loading.
* Dev - WPFactory Admin Menu - Icon added.
* Dev - WPFactory Admin Menu - Moved to the `init` hook.
* Dev - WPFactory Key Manager - Moved to the `init` hook.
* Dev - WPFactory Recommendations - Moved to the `init` hook.
* Dev - WPFactory Admin Menu - Library updated.
* WC tested up to: 9.9.

= 2.2.3 - 12/05/2025 =
* Fix - Vulnerability in the `[alg_wc_atcbl_translate]` shortcode.
* Tested up to: 6.8.
* WC tested up to: 9.8.

= 2.2.2 - 02/02/2025 =
* Fix - Missing library files uploaded via Composer.
* WC tested up to: 9.6.

= 2.2.1 - 27/12/2024 =
* Dev - Composer - `autoloader-suffix` param added.
* WC tested up to: 9.5.

= 2.2.0 - 17/12/2024 =
* Dev - Security - Output escaped.
* Dev - Security - Input sanitized.
* Dev - Plugin settings moved to the "WPFactory" menu.
* Dev - "Recommendations" added.
* Dev - "Key Manager" added.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* WC tested up to: 9.4.
* Tested up to: 6.7.
* Plugin name updated.

= 2.1.1 - 30/07/2024 =
* WC tested up to: 9.1.
* Tested up to: 6.6.

= 2.1.0 - 18/06/2024 =
* Fix - Declaring HPOS compatibility for the free plugin version, even if the Pro version is activated.
* Dev - PHP 8.2 compatibility - "Creation of dynamic property is deprecated" notice fixed.
* Dev - Code refactoring.
* WC tested up to: 8.9.
* Tested up to: 6.5.
* WooCommerce added to the "Requires Plugins" (plugin header).

= 2.0.8 - 23/11/2023 =
* WC tested up to: 8.3.
* Tested up to: 6.4.
* Plugin name updated.

= 2.0.7 - 21/09/2023 =
* wp.org logo updated.

= 2.0.6 - 21/09/2023 =
* Changelog updated.

= 2.0.5 - 21/09/2023 =
* WC tested up to: 8.1.
* Tested up to: 6.3.

= 2.0.4 - 18/06/2023 =
* WC tested up to: 7.8.
* Tested up to: 6.2.

= 2.0.3 - 14/12/2022 =
* Dev - Compatibility with custom order tables for WooCommerce (High-Performance Order Storage (HPOS)) declared.
* WC tested up to: 7.2.

= 2.0.2 - 07/11/2022 =
* WC tested up to: 7.0.
* Tested up to: 6.1.
* Readme.txt updated.
* Deploy script added.

= 2.0.1 - 06/04/2022 =
* WC tested up to: 6.3.
* Tested up to: 5.9.

= 2.0.0 - 06/09/2021 =
* Dev - Shortcodes are now processed in labels.
* Dev - Shortcodes - `[alg_wc_atcbl_user_name]` shortcode added.
* Dev - Shortcodes - `[alg_wc_atcbl_product_title]` shortcode added.
* Dev - Shortcodes - `[alg_wc_atcbl_product_price]` shortcode added.
* Dev - Shortcodes - `[alg_wc_atcbl_product_stock]` shortcode added.
* Dev - Shortcodes - `[alg_wc_atcbl_product_meta]` shortcode added.
* Dev - Shortcodes - `[alg_wc_atcbl_product_func]` shortcode added.
* Dev - Shortcodes - `[alg_wc_atcbl_translate]` shortcode added.
* Dev - "Per Product Tag" section added.
* Dev - "Per User Role" section added.
* Dev - "Per User" section added.
* Dev - Admin settings - Restyled and descriptions updated.
* Dev - Admin settings - All input is properly sanitized now.
* Dev - Plugin is initialized on the `plugins_loaded` action now.
* Dev - Code refactoring.
* Tested up to: 5.8.
* WC tested up to: 5.6.

= 1.3.1 - 17/02/2021 =
* Dev - Localisation - `load_plugin_textdomain()` function moved to the `init` action.
* Tested up to: 5.6.
* WC tested up to: 5.0.

= 1.3.0 - 24/03/2020 =
* Dev - Code refactoring.
* Dev - Admin settings - Descriptions updated.
* Tested up to: 5.3.
* WC tested up to: 4.0.

= 1.2.1 - 26/07/2019 =
* Dev - Admin settings - Descriptions updated; "Your settings have been reset" notice added.
* Tested up to: 5.2.
* WC tested up to: 3.6.

= 1.2.0 - 22/11/2018 =
* Dev - "All Products" section added.
* Dev - Per Product Type & Condition - "On sale" condition options added.
* Dev - Per Product Type & Condition - Options re-checked (i.e., added and/or removed) for all product types and conditions.
* Dev - "Raw" input is now allowed in admin label settings.
* Dev - Admin settings restyled and descriptions updated.
* Dev - Major code refactoring.
* Dev - Plugin URI updated.

= 1.1.0 - 25/07/2017 =
* Dev - WooCommerce v3 compatibility - Getting product ID and type with functions (instead of accessing properties directly).
* Dev - Autoloading plugin options.
* Dev - Link updated from http://coder.fm to https://wpcodefactory.com.
* Dev - Plugin header ("Text Domain" etc.) updated.
* Dev - POT file added.

= 1.0.0 - 14/02/2017 =
* Initial Release.

== Upgrade Notice ==

= 3.0.0 =
New screen at WPFactory > Add to Cart Labels with Preview, labels per language and out of stock labels. Your labels are kept.

= 1.0.0 =
This is the first release of the plugin.
