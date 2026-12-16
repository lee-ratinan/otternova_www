---
title: Product variants
description: Add the versions of a product customers buy, each with its own choices, price, SKU, weight and stock at each store.
keywords: variant, size, colour, color, stock, inventory, sku, price, weight, out of stock
order: 40
updated: 2026-12-06
---

A product's **variants** are the versions customers buy, such as a T-shirt in *Blue, M* and *Red, L*. Each
has its own price and its own stock. You add them in the **Variants** part of the product form; see
[[products-and-services/add-a-product-or-service]].

## Options first

Under **Options**, pick the [[products-and-services/variant-options|variant options]] the variants differ
by, such as *Color* and *Size*. Every variant of the product uses the same options.

A product with one variant needs no option. To add a second variant, pick at least one option, as two
variants of a product can only differ by their choices. If your business has no options yet, add them under
**Products and Services** → **Variant Options** first.

## Adding a variant

Click **Add Variant** for each version, and fill in its row:

| Column | What to enter |
|---|---|
| A choice of each option | Such as *Blue* and *M*. No two variants can have the same choices. |
| **SKU** | Your own stock code, such as *TS-BLUE-M*. Up to 64 characters. Each SKU can be used only once in your business. |
| **Barcode** | The code on the packaging, such as an EAN. Up to 64 characters. |
| **Price** * | 0 or more, with up to 2 decimals, in your business's currency. |
| **Compare-at Price** | Optional. A higher, usual price, to show the price is a deal. It must be higher than **Price**. |
| **Weight (g)** | The weight in grams, used to work out shipping by weight; see [[business/shipping-methods]]. |
| **Status** | **On Sale**, or **Off Sale** to stop selling this variant. |

Save the form when the rows are done.

> [!IMPORTANT]
> Variants cannot be deleted once saved. To stop selling one, set it to **Off Sale**. **Remove** only takes
> away a row that has not been saved yet.

How many variants a product can have depends on your plan: 2 on Free, 10 on Boost, 15 on Velocity and 30
on Quantum. Plans and products are compared in [[plans-and-billing/choose-a-plan]].

## Stock

Under each variant, **Stock** has a field for each of your stores. Enter how many you have there.

- Leave a store **empty** when it does not stock this variant.
- Enter **0** when the store stocks it but has none left.

Changing a figure is a stock count: the number you enter becomes the stock at that store.

> [!NOTE]
> If an order takes some stock while you are counting, saving is stopped, and each changed store shows the
> stock now, such as *Now 4*. Check your count against it and save again, so no order is lost.

## An example

A T-shirt with the options *Color* and *Size*:

| Color | Size | SKU | Price | Compare-at Price | Weight (g) | Status |
|---|---|---|---|---|---|---|
| Blue | M | TS-BLUE-M | 390.00 | 490.00 | 180 | On Sale |
| Blue | L | TS-BLUE-L | 390.00 | 490.00 | 200 | On Sale |
| Red | M | TS-RED-M | 390.00 | | 180 | Off Sale |

## Pictures of a variant

Once the product is saved, you can show a picture for one variant, such as the red T-shirt. Upload it in
the **Images** card and pick the variant under **Shown For**; see
[[products-and-services/add-a-product-or-service]].
