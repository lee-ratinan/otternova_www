---
title: Shipping methods
description: Set how customers get the products they order, by home delivery or store pickup, and what each costs.
keywords: shipping, delivery, deliver, pickup, pick up, courier, postage, shipping fee, delivery fee
order: 40
updated: 2026-12-06
---

Shipping methods are the ways your customers can get the **products** they order on your shop pages: sent
to their address, or picked up at one of your stores. Customers choose one at checkout. Orders of services
only, such as bookings, don't need one.

> [!IMPORTANT]
> If you sell products, add at least one active shipping method. Customers can't place an order with
> products until they can choose one.

## Adding a shipping method

Go to **Business** → **Shipping Methods** and click **Add Shipping Method**.

| Field | What to enter |
|---|---|
| **Store** | **All stores**, or one store to offer it there only. For a store pickup, the store customers pick up at. |
| **Type** * | **Home delivery** or **Store pickup**. See [Types](#types). |
| **Name** * | What customers see, such as *Kerry Express* or *Pick up at Siam Square*. |
| **Description** | More for customers, such as the courier, or when orders can be picked up. |
| **Delivery Takes From (Days)** and **Up To (Days)** | Shown to customers, such as *2–3 days*. Leave empty not to show it. |
| **Status** * | **Active**, or **Inactive** to stop offering it. |
| **Sort Order** * | Lower numbers are shown first, from 0 to 255. |

Then set the fee under **Shipping Fee** (see [The shipping fee](#the-shipping-fee)) and, for a home
delivery, the **Delivery Area** (see [Where you deliver](#where-you-deliver)).

Under **In** each of your website's languages, you can enter the name and description in that language.
Where a language is left empty, the name and description above are shown.

> [!NOTE]
> As with payment methods, customers at a store see your all-store methods and that store's own together,
> so no two of them may have the same name.

## Types

| Type | What happens |
|---|---|
| **Home delivery** | You send the order to the address the customer enters. |
| **Store pickup** | The customer collects the order at a store. If the method is for **All stores**, the customer picks the store at checkout. |

The **Locker or pickup point** type is listed but not available yet.

The products come out of a store's stock. For a store pickup, that is the store picked up at. For a method
of one store, it is always that store.

## The shipping fee

**Fee Based On** decides what the fee brackets are measured in:

- **Order total**: the subtotal of the products in the order, in your business's currency.
- **Weight**: the products' total weight in grams, from each product variant's **Weight (g)** times the
  quantity. Enter the weight of every product variant you ship.

Changing **Fee Based On** means entering the brackets again.

### Fee brackets

Click **Add Bracket** for each range. A bracket has:

| Column | What it means |
|---|---|
| **From** | Where the bracket starts. This amount is included. |
| **Up To** | Where it ends. This amount is not included. Leave empty for no limit. |
| **Fee** | The fee for an order in this bracket. |
| **Then Every** and **Add** | Optional: an extra fee for every step above **From**, or part of a step. |

Brackets may not overlap. An order outside every bracket can't use the method, such as an order too
heavy for it. A method with **no brackets is free**, which is usual for a store pickup.

For example, *50.00 up to 1 kg, then 15.00 for every kg or part of one* is two brackets by **Weight**:

| From | Up To | Fee | Then Every | Add |
|---|---|---|---|---|
| 0 | 1000 | 50.00 | | |
| 1000 | | 50.00 | 1000 | 15.00 |

An order of 2,300 g is 1,300 g above 1,000, which is 2 steps, so the fee is 50.00 + 2 × 15.00 = 80.00.

### Free shipping

**Free Shipping From** makes the fee 0 once the products' total reaches it, whatever the brackets say, even
when the fee is based on weight. Leave it empty for no free shipping.

> [!NOTE]
> Discount codes never reduce the shipping fee, and no tax is added to it.

## Where you deliver

A home delivery method delivers either **Anywhere** in your business's country, or **Only these
provinces**: check each province you deliver to. Customers with an address in another province can't choose
the method. Delivery to other countries isn't offered yet.

> [!TIP]
> To charge more for faraway provinces, add two home delivery methods with different fees, each for its
> own provinces.

## Payment and shipping

A payment method set to **Store pickup only**, such as cash, can't be used with home delivery. See
[[business/payment-methods]].

## Changing or stopping a method

Click a method in the list, then **Edit**. To stop offering one, set its **Status** to **Inactive**.
Shipping methods can't be deleted. Orders that already used it keep it.
