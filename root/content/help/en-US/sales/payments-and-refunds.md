---
title: Payments and refunds
description: Record what customers pay, confirm the transfers they report with a slip, and give money back.
keywords: payment, pay, refund, money back, transfer slip, slip, bank transfer, confirm payment, verify payment, deposit, partial payment, unpaid
order: 30
updated: 2026-12-06
---

OtterNova doesn't take payments for you. Customers pay you by the methods you set up in
[[business/payment-methods]], such as cash, a bank transfer or a PromptPay QR code, and you record each
payment on the order. The order's **Payment status** follows what you record; see [[sales/orders]].

Open an order and find **Payments and refunds**. It lists each payment and refund with its **Date**,
**Type**, **Method**, **Amount**, **Status**, **Details** and who recorded it, followed by the amounts
**Paid** and **Refunded** and the **Balance due**.

## When a customer reports a payment

A customer who pays by transfer can tell you they paid, with a slip, when they order. The payment shows
as **Pending**, with *The customer says they paid*.

1. Click **View slip** to see the slip they sent.
2. Check that the money really reached your account.
3. Click **Received** if it did, or **Failed** if it did not, with the reason if you like.

Click **Void** if the payment is no longer expected, such as when the customer paid another way.

> [!WARNING]
> A slip can be faked. Click **Received** only once you see the money in your account.

## Recording a payment

When a customer pays and nothing is recorded yet, such as cash at the store:

1. Click **Record payment**.
2. Enter the **Amount**. It can't be more than the balance due.
3. Pick the **Payment method**. *As ordered* is the one the customer chose.
4. Pick the **Status**: **Succeeded** for money you have, **Pending** for money you are waiting for, or
   **Failed**.
5. Enter a **Reference**, such as the bank's reference or your receipt number, and a **Note** if you like.
6. Click **Save**.

A customer can pay in parts, such as a deposit now and the rest on the day. Record each part; the order is
**Partially paid** until the balance due is 0.

A pending payment can later be marked **Received**, **Failed** or **Void**.

## Recording a refund

Only owners and managers can record refunds.

1. Give the money back to the customer yourself, such as by bank transfer.
2. On the order, click **Record refund**.
3. Enter the **Amount**. It can't be more than what was paid and not refunded yet.
4. Pick the method, the status and a reference, then click **Save**.

The order becomes **Partially refunded** or **Refunded**.

## Refunds of cancelled orders

When an order that was paid is cancelled, the order shows **Refund due**, with the amount, and owners and
managers are notified. In the list, filter **Refund** by **Refund due** to find them all.

- Record the refund as above. Once all of it is refunded, the order shows *Refund settled*.
- If you keep part of it, such as a late-cancellation fee, click **Close without refund** and give the
  reason, such as *Late-cancellation fee kept*. The rest is no longer due.

Your cancellation rules and fees are set in your business details; see
[[getting-started/setting-your-business]].
