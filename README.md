# Cash on Delivery

Offer cash on delivery with configurable fees and order limits by carrier, delivery zone and currency.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us`, `en-ca`, `en-ie` → [English](README.md) · `fr-fr`, `fr-be`, `fr-ca`, `fr-lu` → [Français](README.fr.md) · `de-de`, `de-be`, `de-lu` → [Deutsch](README.de.md)

`nl-nl`, `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no`, `no`, `nn`, `nn-no` → [Norsk bokmål](README.nb.md)

`is-is` → [Íslenska](README.is.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Overview

Offer cash on delivery with a fixed or percentage fee, configurable order limits and separate rules for each shop. The fee is saved as a line in the order and invoice.

## Main features

First matching rule wins. Amounts use the shop default currency. Offer limits use products after product and cart discounts, including tax, without shipping, gift wrapping or the COD fee. Fee calculation and Free from use the full cart total before the COD fee. PrestaShop applies coupons natively; split shipments remain unsupported.

## Supported versions

PrestaShop 8.x · PrestaShop 9.x

## Installation

Back up and test on staging. Download the installation ZIP and SHA256 from GitHub release assets, verify the checksum and upload through Module Manager. Do not install the automatic Source code ZIP.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configuration

Each shop has independent rules and fee products. Select a shop to configure cash on delivery.

**Settings → Cash on delivery rules → Add new rule**

- **Add new rule**. Add new rule opens a separate empty rule form and hides the table.
- **Carrier**. Choose the delivery carrier to which this rule applies. The carrier reference is retained when PrestaShop creates a new carrier version. Create separate rules for different carriers.
- **Carrier zone**. Choose the geographic zone of the delivery address. Only a matching carrier and zone can select this rule; the first active matching rule wins.
- **Allowed currencies**. Select the active currencies in which this rule may be offered. At least one currency must be selected; an empty selection matches no currency. Monetary thresholds still use the shop default currency.
- **Active**. On makes this rule eligible. Off preserves the rule but excludes it from checkout matching. Check rule order when several rules match.

- **Fee type**. Select a fixed fee or a percentage. Fee calculation uses the full discounted cart total including tax, shipping and gift wrapping before the COD fee; this is separate from products-only offer limits. The nominal fee is shown next to COD in checkout. The standard checkout button submits the order directly; there is no extra confirmation page.
  - **Fixed amount**. Add the entered monetary fee.
  - **Percentage**. Calculate the entered percentage of the eligible cart base; 2 means two percent.
- **Fee**. Enter a non-negative amount for Fixed amount or a percentage from 0 to 100 for Percentage. Up to six decimal places are accepted.
- **Fee tax rules group**. Select the existing PrestaShop tax rules group for the fee; No tax applies no tax group. Tax rules determine the resulting fee tax, not this manual.
- **Entered fee includes tax**. On treats the entered fee as including tax. Off treats it as excluding tax. Choose the matching tax rules group and verify the resulting checkout price.

- **Offer from**. Minimum products total for offering COD, including tax and after native product discounts and cart coupons. Shipping, gift wrapping and COD service products are excluded. Enter the amount in the selected shop default currency. The exact minimum is allowed; zero disables a positive lower limit. Example: minimum 15 EUR and discounted products worth 10 EUR do not offer COD even when shipping increases the order total.
- **Offer up to (0 = unlimited)**. Maximum products total for offering COD, using the same discounted tax-inclusive products-only basis as the minimum. The exact maximum is allowed; a higher amount hides COD. Enter the amount in the shop default currency. Zero means unlimited; a positive maximum must not be below the minimum. Limits and coupons are checked again when the order is confirmed.
- **Free from (0 = disabled)**. At this full discounted cart total including tax, shipping and gift wrapping, the matching rule charges no COD fee. Zero disables the free-fee threshold, not the rule.

- **Save**. Save validates the open rule, stores it for the selected shop and returns to the table. Editing fields or switches alone does not save anything. Back to rules discards unsaved changes.
- **Edit**. Use the pencil icon in a rule row to open its populated form without the table. Save updates that rule in its existing position; it does not create a copy. If another administrator changes the list, reload it before saving.
- **Delete selected rule**. Use the delete icon in the selected row to open a confirmation dialog. Confirming permanently removes only that rule from the selected shop; Cancel or Escape keeps it unchanged. The remaining rules retain their order. Reload the list if it changed in another browser tab.
- **Back to rules**. Back to rules returns to the table without saving the open form. Unsaved changes are discarded.

**Manual**. Find the same tab and setting name as in the configuration form. Each entry explains its effect, what to enter and the available choices. Change settings for one shop, then use the Save button of that section.

## Usage

Pay the order total to the carrier on delivery.

**Initial unpaid order state**. The module automatically uses its Cash on delivery order status for every COD order, including existing rules. It confirms the order without marking it paid, enables customer email notifications and assigns the system order_conf template. No other status can be selected here. The same native status is shared by shops; existing orders are unchanged.

## Testing and verification

In a test shop, place one COD order as a guest and one as a signed-in customer. Test the exact offer limits, a coupon, a cart below the minimum, and an eligible cart with a waived fee. Confirm the final amount, fee line, unpaid COD status, invoice and customer emails.

## Troubleshooting

If COD is missing, check the selected shop, rule status and priority, carrier, delivery zone, currency and discounted product total. If checkout returns without creating an order, reload it and retry with the updated cart. Check the latest module entry under Advanced Parameters → Logs.

## Updates

Back up, install a reviewed release ZIP on staging and repeat acceptance checks. The update panel checks metadata; it does not install updates automatically.

## License

[MIT License](LICENSE)

PrestaShop module by [joobox.eu](https://joobox.eu/)

## Author and support

This free GitHub module has no individual technical support. Installation, configuration, production testing, updates and troubleshooting are paid Joobox PrestaShop Cloud services or services expressly agreed with JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

## Technical reference

### Rule and fee calculation

Rules and fee-product mappings are stored under shop-specific configuration keys `JOOIM_COD_RULES_SHOP_<id>` and `JOOIM_COD_PRODUCTS_SHOP_<id>`. The rule uses the carrier reference and delivery zone. Supported cart currencies are converted to the selected shop's default currency for monetary thresholds. Amount inputs must be finite and between 0 and 100,000,000. Percentage fees accept up to 100. A positive maximum must be at least the minimum. The carrier, zone, currency and tax group are checked against the shop's configuration.

The offer limits use discounted merchandise including tax, excluding delivery, gift wrapping and the COD service. Percentage fees and fee waivers use the total discounted cart including delivery and wrapping before the COD fee. PrestaShop applies product reductions and cart coupons. Eligible coupons can also reduce the COD fee. The tax group and tax-inclusive setting determine how the fee is priced.

### Checkout and service product

The standard checkout order button submits COD directly for registered customers and guests. The module checks cart ownership and a signed snapshot of the goods, discounts, rule and disclosed fee. A MySQL per-cart lock serializes checkout updates. The module adds a hidden virtual service product before native order validation so the fee is recorded in order details and invoices. Pending fee lines are removed when leaving the COD flow. The final amount uses the native cart calculation and is capped at the signed discounted cart total plus the disclosed fee. Split shipments and group reductions on the service product remain outside the supported flow.

The module restores a nonpositive service-product quantity to an internal reserve of 1,000,000,000 through PrestaShop stock APIs in the shop context. Positive stock is retained. The service remains reserved for checkout. Preserve fee products and historical order lines during recovery. If rollback is needed, restore the matching module files and configuration or database backup.

### Order status and emails

New COD orders use the managed **Cash on delivery** order status. It confirms the order and leaves it unpaid. The status has customer email enabled and selects the system `order_conf` template for installed languages. The native status is shared across shops. A same-version file replacement can recover missing status configuration when opening Settings or using checkout. Existing orders keep their status.

PrestaShop can send an initial status notification and a separate native order confirmation. Verify rendered templates and received messages on your staging installation.

### Platform verification

The declared target is PrestaShop 8.0.0 through 9.x. Select the PHP version supported by the exact PrestaShop release. Test native checkout, currency rounding, repeat orders, stock, order edits and concurrent payments with the intended theme and database. [PrestaShop 8 requirements](https://devdocs.prestashop-project.org/8/basics/installation/system-requirements/) · [PrestaShop 9 requirements](https://devdocs.prestashop-project.org/9/basics/installation/system-requirements/)
