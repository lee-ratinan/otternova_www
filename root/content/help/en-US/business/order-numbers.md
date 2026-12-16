---
title: Order numbers
description: Choose how your order numbers look, with a prefix, a date and a running number, and when the count starts again.
keywords: order number, invoice number, receipt number, running number, prefix, numbering, reset number
order: 60
updated: 2026-12-06
---

Every order your business takes, on your shop pages or at the counter, gets an order number such as
**IN2611-0001**. Customers see it in their emails and on their receipts, and your team uses it to find the
order in **Sales**. Under **Business** → **Order Numbers** you choose how the numbers look.

An order number is made of four parts:

| Part | In IN2611-0001 | Setting |
|---|---|---|
| Prefix | **IN** | **Prefix** |
| Date | **2611** (November 2026) | **Date part** |
| A dash | **-** | Always there |
| Running number | **0001** | **Running number**, and **Start again from 1** |

Until you change them, your numbers look like **IN2611-0001**: prefix *IN*, year and month, and a count of 4
digits that starts again every month.

## Changing how numbers look

Go to **Business** → **Order Numbers** and click **Edit**.

| Setting | Choices |
|---|---|
| **Prefix** | Up to 4 letters, A to Z, such as *SPA* or *BKK*. Leave it empty for none. |
| **Date part** | **None**, **Year** (26), **Year and month** (2611), or **Year, month and day** (261113). |
| **Start again from 1** | **Never**, **Every year**, **Every month** or **Every day**. |
| **Running number** | **3** to **6** digits, such as 001 or 000001. |

The page shows the **Next order number**, the number your next order will get, and an example of how the
first number of a period will look once saved. Save to apply.

> [!NOTE]
> Orders that already have a number keep it. Only new orders use the new settings.

### What the settings mean

- **Running number** is the least width. When you pass 9999 with 4 digits, the next number is simply
  longer: 10000. Nothing breaks.
- The date is the date on your business's clock, which is the timezone of your first physical store.
- An order gets its number only when it is placed, so numbers have no gaps from carts that were never
  ordered.
- Each prefix keeps its own count. If you change to a new prefix, its numbers start from 1.

## Starting again from 1

The running number can't start again more often than the date part shows, or two orders would get the
same number:

| Start again from 1 | Needs a date part of |
|---|---|
| **Every day** | Year, month and day |
| **Every month** | Year and month, or Year, month and day |
| **Every year** | Any date |
| **Never** | Anything, including none |

### Examples

| Prefix | Date part | Start again | Digits | Numbers look like |
|---|---|---|---|---|
| IN | Year and month | Every month | 4 | IN2611-0001, IN2611-0002, then IN2612-0001 |
| SPA | Year | Every year | 5 | SPA26-00001 |
| BKK | Year, month and day | Every day | 3 | BKK261113-001 |
| *(none)* | None | Never | 6 | -000001, -000002 … |

> [!TIP]
> If you take many orders, choose a date part and a reset so the running number stays short. If you take
> few, *Every year* with 4 digits keeps numbers easy to read out over the phone.
