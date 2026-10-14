# JOOIM Cash on delivery

PrestaShop 8.x/9.x payment module by JOO INTERNET MEDIA LTD.

Development version. Install the ZIP from `dist/` on staging first. The cash-on-delivery fee is a native, hidden virtual product inserted into the cart **before** order validation. PrestaShop creates its order detail, tax and invoice records. Editing other products in Back Office therefore preserves the original fee through normal order recalculation. There are no core overrides. Explicitly deleting or editing the fee line changes it like any other order line.

Configuration is per shop: carrier (stable carrier reference), delivery zone, fixed amount or percentage, fee, inclusive minimum/maximum cart amount, free fee threshold, currencies, active flag, input with/without tax, tax rules group, and initial order state. First matching active rule wins. Zero maximum/free threshold disables that limit. Monetary settings use the shop default currency; amounts are converted to the cart currency. Thresholds and percentage base use the whole cart total including tax and shipping, before the fee. Tax is calculated by PrestaShop for the configured tax address. Without-tax input still attracts the selected tax group; group 0 means no tax.

A separate final confirmation shows the fee and exact order total. If the cart changes, refresh that confirmation. Pending fee items are removed when leaving this confirmation; ordered cart fee prices are retained. Changing rules does not reprice existing orders.

Current conservative limits: one delivery package/carrier, no cart discount rules or group reductions on the fee product, and no virtual-only carts. This avoids silently discounting the fee or splitting it between orders. Removing these limits requires further integration work. If the fee changes a shipping price band or free-shipping threshold, checkout is refused rather than charging a total different from the confirmation. Frontend requests for a cart are serialized by a MySQL advisory lock; simultaneous requests may need retrying. External payment webhooks that bypass frontend controllers require additional concurrency testing. Test reorder, order edits, cancellation, refunds, tax exemptions, carrier version changes and invoices on your exact installation. Existing dm_cashondelivery orders and settings are not migrated.

The configuration includes **Joobox support for this module**, **Update check** (GitHub releases, no automatic installation), and a `joobox.eu` footer link which yields to an existing link from another module.

Version `1.1.0` supports multishop with independent rules, base currencies and fee products for each shop. In the group/all-shops view, select an authorized shop from the overview to edit its rules. Shared rules and bulk group/all-shop writes are not applied. A form opened for one shop cannot save into another shop after switching context. Each cart and fee quote must match the current shop; shared-customer configurations do not transfer COD fees between shops. Fee products and cart-specific prices stay separate, including when stock is shared within a shop group.

English is the source/fallback language. Complete English, Slovak, Czech, German, French and Polish catalogues cover configuration, checkout, validation messages, support/update panels and the footer. Fee products receive names for each installed language. Edit `tools/translations.json` and run `python3 tools/build-translations.py` to regenerate the catalogues.

To upgrade from `1.0.0`, keep the module installed, upload the `1.1.0` installation ZIP and run the module upgrade in Module Manager. The upgrade preserves exact legacy shop settings; original global settings are assigned only to the default shop. Fee products belonging to another shop are not reused. Existing orders and their fee amounts are preserved. Review every shop after upgrading, including any shop whose old product association was invalid.

Run `php tests/run.php` and `python3 tools/build-release.py`. Local project documents in `.local/` are ignored by Git and excluded from release archives. No production deployment is included.
