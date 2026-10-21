# Cash on Delivery – COD Payment

Adds a cash-on-delivery payment option with carrier, zone and currency rules. A hidden virtual fee product enters the cart before native order validation, so order details and invoices retain the fee.

| | |
| --- | --- |
| Module | `jooim_cash_on_delivery` |
| Source version | `1.2.0` |
| Target platforms | PrestaShop 8.x and 9.x; staging validation required |
| Author | JOO INTERNET MEDIA LTD |

## Features and scope

Carrier reference, delivery zone, cart currency and base-currency total select the first active matching rule. FeeCalculator computes a fixed amount or percentage and the free-fee threshold. Cart-specific prices and checkout snapshots feed native validateOrder. MySQL cart locks serialize updates; pending fee lines are removed when leaving this payment flow.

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
