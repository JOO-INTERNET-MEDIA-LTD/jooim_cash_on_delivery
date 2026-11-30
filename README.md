# Cash on Delivery – COD Payment

Adds a cash-on-delivery payment option with carrier, zone and currency rules. A hidden virtual fee product enters the cart before native order validation, so order details and invoices retain the fee.

| | |
| --- | --- |
| Module | `jooim_cash_on_delivery` |
| Source version | `1.00.00` |
| Target platforms | PrestaShop 8.x and 9.x; staging validation required |
| Author | JOO INTERNET MEDIA LTD |

## Features and scope

Carrier reference, delivery zone, cart currency and base-currency total select the first active matching rule. FeeCalculator computes a fixed amount or percentage and the free-fee threshold. Cart-specific prices and checkout snapshots feed native validateOrder. MySQL cart locks serialize updates; pending fee lines are removed when leaving this payment flow.

Guest checkout is supported without forcing account login; cart ownership and signed payment confirmation are still validated.

## Requirements and compatibility

Use a PHP version supported by your selected PrestaShop release. The full PHP/core version matrix has not been certified. No third-party credentials. Configure the native order state, carrier, zone, currencies and tax rule group.

## Installation

1. Back up shop files/database and use staging first.
2. Download an approved installation ZIP and its SHA256 from the release assets.
3. Verify the checksum and upload the ZIP through Module Manager.
4. Install and select the intended shop before configuration.
5. Test the module’s actual workflow and theme hooks before production.

Do not install GitHub’s automatic **Source code ZIP**. The archive must contain one `jooim_cash_on_delivery/` root with its module entry point.

## Configuration and usage

JOOIM_COD_RULES_SHOP_<id> and JOOIM_COD_PRODUCTS_SHOP_<id> are JSON stored globally under explicitly shop-specific names. Rule fields: carrier reference, zone, currencies, active, fixed/percent type, fee, minimum, maximum, free_from, tax_group, tax_included and state. Amounts must be finite, nonnegative and at most 100000000; percent fees cannot exceed 100; maximum cannot be below minimum. Zero maximum/free_from disables that bound. Carrier, zone, state and tax group must exist. Empty rules mean no offered COD method.

### Minimum and maximum order amounts

In **Settings → Cash on delivery rules**, use **Offer from** and **Offer up to (0 = unlimited)**. Both bounds use merchandise after product reductions and native cart coupons, including tax, excluding shipping, gift wrapping and COD service products. Enter amounts in the selected shop default currency; other allowed cart currencies are converted using PrestaShop rates. Both exact bounds are allowed. Zero maximum means unlimited.

For example, a 15 EUR minimum hides COD for 10 EUR of discounted products even if shipping brings the order above 15 EUR. With a 100 EUR maximum, 100 EUR is allowed and 100.01 EUR is hidden. Rules remain isolated by shop.

Percentage and amount coupons now use native PrestaShop calculations. Eligible coupons can also discount the COD service product. COD is submitted directly by the standard checkout order button, with no separate module confirmation page. The nominal fee is disclosed next to the payment method. The module signs the merchandise, rule, coupon and fee authorization, inserts the native service on POST and rechecks the signed state. The final native total cannot exceed the signed discounted cart total plus the disclosed fee; eligible coupons may reduce the fee. A changed or expired coupon requires refreshing checkout before ordering. The percentage fee and **Free from** retain their full discounted cart basis, including shipping and wrapping before COD; they are separate from the offer limits. Split shipments and group reductions on the service product remain unsupported.

## Languages

English source uses the module’s existing PrestaShop translation mechanism. Bundled language coverage varies by module and installed shop languages. Belgian locales use French/Dutch/German variants; Canadian locales use English/French variants. New wording may use English fallback where a locale is incomplete. Native-speaker review is not claimed.

## Troubleshooting and known limitations

Real checkout concurrency, native order edits, rounding, shared customers and reorder behavior require PrestaShop/MySQL staging. COD is a native order payment integration; no online gateway transaction is performed.

Check the selected shop, configured credentials/options, assigned hooks, PHP extensions and PrestaShop cache first. Redact access URLs, secrets and customer data before sharing diagnostic output.

## Updates, uninstall and recovery

Apply reviewed installation packages on staging, retain a backup and recheck hooks/translations afterward. Source versions and existing releases are independent for each module. No automatic release or remote installation is performed.

Keeps fee products/cart prices referenced by historical orders; do not delete fee products or native order lines as part of rollback.

For rollback, restore matching module files and the corresponding configuration/database backup when necessary.

## License and support

See [LICENSE](LICENSE) for the actual terms.

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://support.joobox.eu) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

### COD rules and service stock

Rules appear in a compact table with carrier, zone, fee, amount limits, currencies and status. Add and Edit open a separate form; Back returns without saving. Delete opens a confirmation dialog; Cancel or Escape leaves the rule unchanged. Rule ordering and current-shop isolation are preserved. Concurrent changes require reloading the list before saving. The Manual explains these actions in all 28 supported languages.

The hidden virtual COD service product is checked before fee preparation. Zero or negative stock is restored to an internal reserve of 1,000,000,000 using native stock APIs in the current shop context; positive stock is retained. The product remains unavailable for public purchase. Version remains **1.00.00**.

### Confirmed COD orders

Installation creates the native Cash on delivery order status (Slovak: Objednávka s dobierkou). All new COD orders use this status, including orders matching existing rules. The status confirms the order (`logable=1`) without marking it paid (`paid=0`), enables customer emails (`send_email=1`) and assigns the system `order_conf` template in every installed language. Same-version file updates recover the status on the next settings/checkout use. Historical orders and other payment states are preserved.
