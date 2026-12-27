=== Payment Gateways by Customer Location for WooCommerce ===
Contributors: wpcodefactory, anbinder, karzin, omardabbas
Tags: woocommerce, payment gateway, location, ecommerce
Requires at least: 4.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.9.0
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Set countries, states, cities or postcodes to include/exclude for WooCommerce payment gateways to show up.

== Description ==

**Payment Gateways by Customer Location for WooCommerce** plugin lets you set locations to include/exclude for WooCommerce payment gateways to show up.

You can set options for **any payment gateway** (including custom gateways).

### &#9989; Main Features ###

Locations include:

* **countries**,
* **states**,
* **cities**, or
* **postcodes**.

**Country** can be detected by:

* billing country,
* shipping country, or
* automatically by visitors IP.

**State**, **city** and **postcode** can be detected either by:

* billing state/city/postcode, or by
* shipping state/city/postcode.

**Postcodes** can have wildcards (`CB23*`) and ranges (`90210...99000`). **States** can be from any country.

If a gateway is missing, enable the log: it names the rule that has hidden the gateway.

The plugin works with the classic checkout, with the Checkout block, and with payment links of your orders.

### &#127942; Pro Version ###

With [Payment Gateways by Customer Location for WooCommerce Pro](https://wpfactory.com/item/payment-gateways-by-customer-location-for-woocommerce/) you can also:

* show or hide gateways by **shipping zone**,
* hide gateways when the billing and shipping countries differ, or when the IP address is from another country,
* choose a **fallback gateway** for when your rules hide all gateways,
* write your own message for when no gateway is left.

### &#128472; Feedback ###

* We are open to your suggestions and feedback. Thank you for using or trying out one of our plugins!
* [Visit plugin site](https://wpfactory.com/item/payment-gateways-by-customer-location-for-woocommerce/).

### &#8505; More ###

* The plugin is **"High-Performance Order Storage (HPOS)"** compatible.

== Installation ==

1. Upload the entire plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Start by visiting plugin settings at "WPFactory > Payment Gateways by Customer Location".

== Frequently Asked Questions ==

= Does it work with the Checkout block? =

Yes, and with the classic checkout.

= Can I use several rules for one gateway? =

Yes. If a gateway has rules in several sections, for example a country and a postcode, the customer must pass all of them.

= Why is a gateway missing? =

Enable "Log hidden gateways", open the checkout, then see "WooCommerce > Status > Logs".

= What is "Improved matching"? =

It ignores accents and dashes in cities, and spaces in postcodes. It also checks the country of a state, and leaves the United Kingdom out of "European Union". It is enabled on new installs. If you have used the plugin before, enable it in the general settings, then check your checkout.

= Can it hide Apple Pay, Google Pay or PayPal buttons? =

Not always. Those buttons are added by the gateway plugin, outside of the list of payment gateways. Turn them off in that plugin.

== Screenshots ==

1. Payment Gateways by Country.

== Changelog ==

= 1.9.0 - 28/12/2026 =
* Fix - Checkout block - City and postcode rules now use the customer's address (instead of the shop address).
* Fix - Payment links - Rules now use the address of the order.
* Fix - City and postcode in the page URL no longer override the customer's address.
* Feature - "Improved matching" option added: accents in cities, spaces in postcodes, country of a state, "European Union" without the United Kingdom (disabled by default for existing stores).
* Feature - States - States of other countries can be added.
* Feature - "Log hidden gateways" option added.
* Feature - Pro - "Shipping Zones" section added.
* Feature - Pro - Address check added: billing and shipping countries differ, IP address from another country.
* Feature - Pro - "Fallback gateway" and "Message" options added for when no gateway is left.
* Dev - Developers - `alg_wc_gateways_by_location_available_payment_gateways` filter added.
* Dev - Admin settings restyled. All settings are in the same place.
* Dev - Cart and Checkout blocks compatibility declared.
* Dev - WPFactory Cross-Selling - Library updated (to v1.2.4).
* Dev - WPFactory Key Manager - Library updated (to v1.1.3).
* Tested up to: 7.2.

= 1.8.1 - 20/11/2026 =
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.7).
* WC tested up to: 11.3.
* Requires PHP: 7.4.

= 1.8.0 - 10/09/2026 =
* Dev - Free version now can handle any payment gateway.
* Dev - Admin settings descriptions updated.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.2).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.5).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* WC tested up to: 11.1.
* Tested up to: 7.1.

= 1.7.3 - 27/05/2026 =
* WC tested up to: 10.8.
* Tested up to: 7.0.

= 1.7.2 - 05/09/2025 =
* WC tested up to: 10.1.

= 1.7.1 - 06/07/2025 =
* Dev - WPFactory Admin Menu - Library updated.
* Dev - WPFactory Admin Menu - Moved to the `init` hook.
* Dev - WPFactory Admin Menu - Icon added.
* Dev - WPFactory Recommendations - Moved to the `init` hook.
* Dev - WPFactory Key Manager - Moved to the `init` hook.
* Dev - General - "Enable plugin" option removed.
* Dev - Code refactoring.
* WC tested up to: 9.9.
* Tested up to: 6.8.

= 1.7.0 - 29/03/2025 =
* Dev - Security - Output escaped.
* Dev - Security - Input sanitized.
* Dev - Countries - Added default WooCommerce countries support before custom countries.
* Dev - Plugin settings moved to the "WPFactory" menu.
* Dev - "Recommendations" added.
* Dev - "Key Manager" added.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Tested up to: 6.7.
* WC tested up to: 9.7.

= 1.6.1 - 30/07/2024 =
* Tested up to: 6.6.
* WC tested up to: 9.1.

= 1.6.0 - 21/06/2024 =
* Dev - "High-Performance Order Storage (HPOS)" compatibility.
* Dev - PHP 8.2 compatibility - "Creation of dynamic property is deprecated" notice fixed.
* Dev - Postcodes - Admin settings descriptions updated.
* Tested up to: 6.5.
* WC tested up to: 9.0.
* WooCommerce added to the "Requires Plugins" (plugin header).

= 1.5.4 - 26/09/2023 =
* Tested up to: 6.3.
* WC tested up to: 8.1.
* Plugin icon, banner updated.

= 1.5.3 - 18/06/2023 =
* WC tested up to: 7.8.

= 1.5.2 - 07/06/2023 =
* Tested up to: 6.2.
* WC tested up to: 7.7.

= 1.5.1 - 28/10/2022 =
* Tested up to: 6.0.
* WC tested up to: 7.0.
* Readme.txt updated.
* Deploy script added.

= 1.5.0 - 09/02/2022 =
* Dev - "Cities" section added.
* Dev - Developers - `alg_wc_gateways_by_location_get_location` filter added.
* WC tested up to: 6.2.
* Tested up to: 5.9.

= 1.4.0 - 27/06/2021 =
* Dev - Settings - Using gateway admin titles instead of the frontend titles.
* Dev - Plugin is initialized on `plugins_loaded` action now.
* Dev - Code refactoring.
* WC tested up to: 5.4.
* Tested up to: 5.7.

= 1.3.0 - 03/12/2020 =
* Fix - Postcodes - "Invalid payment method" checkout error fixed.
* Dev - `load_plugin_textdomain` moved to the `init` hook.
* WC tested up to: 4.7.

= 1.2.0 - 28/10/2020 =
* Dev - General - Detect country by - Geolocation availability description added.
* Dev - JS minified.
* Dev - Code refactoring.
* Dev - Admin settings descriptions updated.
* WC tested up to: 4.6.
* Tested up to: 5.5.

= 1.1.2 - 02/01/2020 =
* Dev - "Cash on delivery (COD)" option moved to free version.
* Dev - Code refactoring.
* WC tested up to: 3.8.
* Tested up to: 5.3.

= 1.1.1 - 21/06/2019 =
* WC tested up to: 3.6.
* Tested up to: 5.2.

= 1.1.0 - 27/02/2019 =
* Fix - Countries - Exclude countries - "European Union" selection fixed.
* Dev - "Force JavaScript checkout update" option added.
* Dev - "Check payments" and "PayPal" options moved to free version.
* Dev - Major code refactoring.
* Dev - Admin settings restyled etc.
* Dev - Plugin URI updated.
* Dev - POT file added.
* Dev - readme.txt description expanded.

= 1.0.0 - 29/04/2018 =
* Initial Release.

== Upgrade Notice ==

= 1.0.0 =
This is the first release of the plugin.
