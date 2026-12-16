---
title: Discounts
description: Create discount codes your customers type at checkout, and set what they take off, when, and how often.
keywords: discount, discount code, coupon, promo code, promotion, voucher, sale, percent off, code not working
order: 50
updated: 2026-12-06
---

A discount is a code your customers type at checkout, such as **WELCOME10**, to pay less. Customers can
use a code on your shop pages, and your staff can enter one when they take an order at the counter. One
order takes one code.

> [!NOTE]
> These are your discounts for **your** customers. They have nothing to do with the discount codes
> OtterNova gives on its plans; see [[plans-and-billing/choose-a-plan]].

## Adding a discount

Go to **Business** → **Discounts** and click **Add Discount**.

### Discount

| Field | What to enter |
|---|---|
| **Code** * | What customers type, such as *WELCOME10*: 3 to 30 letters, digits, dashes and underscores. It is saved in upper case, and customers can type it in any case. Each code in your business must be different. |
| **Description** | Shown to customers with the discount, such as *10% off your first order*. |
| **Discount Type** * | **Percentage (%)** or **Fixed amount**. |
| **Discount** * | The percent off (up to 100), or the amount off in your business's currency. |
| **Applies To** * | **The whole order**, **Products only** or **Services only**. |
| **Status** * | **Active**, or **Inactive** so it can't be used. |

### Limits

| Field | What to enter |
|---|---|
| **Minimum Subtotal** | The subtotal the discounted lines must reach. Leave empty for any subtotal. |
| **Maximum Uses** | How many orders may use the code. Leave empty for no limit. |
| **Valid From** | When customers can start using it, in your local time. Leave empty to make it valid now. |
| **Expires At** | When it stops working, in your local time. Leave empty so it never expires. |

Save the form.

## What a discount takes off

The discount is worked out on the lines it **applies to**:

- **The whole order**: every product and service in the order.
- **Products only**: only the products.
- **Services only**: only the services, such as bookings and seats in a session.

A **percentage** takes that percent off those lines. A **fixed amount** takes that amount off them, but
never more than they cost. The discount is shared over the lines by their prices, and tax is worked out
on what is left.

> [!IMPORTANT]
> **Shipping fees are never discounted.** For free shipping, use **Free Shipping From** on a shipping
> method instead; see [[business/shipping-methods]].

**Minimum Subtotal** counts only the lines the discount applies to. A *Products only* code with a minimum
of 500.00 needs 500.00 of products, whatever the services in the order add up to.

### Examples

| Code | Settings | An order of 800.00 products and 400.00 services |
|---|---|---|
| WELCOME10 | 10%, the whole order | 120.00 off |
| SPA200 | 200.00, services only | 200.00 off |
| SHOP500 | 100.00, products only, minimum 500.00 | 100.00 off |
| BIGSPA | 100.00, services only, minimum 500.00 | Not accepted: the services come to 400.00 |

## When a code is not accepted

The customer, or your staff at the counter, sees why:

| Message | Why |
|---|---|
| **Unknown code.** | No such code, or it is inactive, or its **Valid From** has not come yet. |
| **This code has expired.** | Its **Expires At** has passed. |
| **This code has been used up.** | It reached its **Maximum Uses**. |
| **This code does not apply to this order.** | The order has none of the lines it applies to, such as a *Services only* code on an order of products. |
| **Needs a subtotal of at least …** | The lines it applies to don't reach the **Minimum Subtotal**. |

## The list of discounts

**Discounts** lists your codes with how many times each was used, and its status:

| Status | Meaning |
|---|---|
| **Active** | Customers can use it now. |
| **Scheduled** | Its **Valid From** has not come yet. |
| **Expired** | Its **Expires At** has passed. |
| **Used up** | It reached its **Maximum Uses**. |
| **Inactive** | You turned it off. |

Each order placed with a code counts as one use. When an order is cancelled, its use is given back.

## Changing or stopping a discount

Click a discount in the list, then **Edit**. Orders already placed keep the discount they got.

Discounts can't be deleted, because orders refer to them. To stop a code, set its **Status** to
**Inactive**, or set **Expires At**.

> [!TIP]
> For a code you want only a few people to use, such as a thank-you to regular customers, set **Maximum
> Uses** and an **Expires At** so it can't spread for long.
