---
title: Payment methods
description: Set the ways your customers can pay, such as cash, bank transfer or a PromptPay QR code, at every store or at one.
keywords: payment, pay, payment method, promptpay, qr code, bank transfer, cash, credit card, card, accept payment, how customers pay
order: 30
updated: 2026-12-06
---

Payment methods are the ways your customers can pay you: the choices they see at checkout on your shop
pages, and the ones your staff pick when they take an order at the counter. You collect the money
yourself. OtterNova shows the customer how to pay, and your staff confirm the payment when it arrives.

> [!IMPORTANT]
> Customers can't place an order on your shop pages until you have at least one active payment method.
> Add one before you share your shop.

## Adding a payment method

Go to **Business** → **Payment Methods** and click **Add Payment Method**.

| Field | What to enter |
|---|---|
| **Store** | **All stores**, or one store to offer it there only, such as the bank account of one branch. |
| **Customers Pay By** * | **Cash**, **Bank Transfer**, **PromptPay** or **Other**. |
| **Handled By** * | How the customer is told to pay. See [below](#how-the-customer-is-told-to-pay). |
| **PromptPay ID** * | Only for a PromptPay QR code. See [below](#promptpay-qr-code). |
| **Name** * | What customers see, such as *Cash* or *Bank Transfer – KBank*. Up to 100 characters. |
| **Instruction** | What customers are told, such as the bank, account number and account name. Needed when the method is handled by showing the instruction. |
| **Status** * | **Active**, or **Inactive** to stop offering it. |
| **Shipped Orders** * | **Allowed**, or **Store pickup only**. See [below](#cash-and-shipped-orders). |
| **Sort Order** * | Lower numbers are shown first, from 0 to 255. |

Under **In** each of your website's languages, you can enter the name and instruction in that language.
Where a language is left empty, the name and instruction above are shown.

> [!NOTE]
> Customers at a store see your all-store methods and that store's own together, so no two of them may
> have the same name. Two different stores may each have their own *Bank Transfer*.

## How the customer is told to pay

| Handled By | What the customer sees | Works with |
|---|---|---|
| **Show the instruction** | Your **Instruction** text, such as *Bring cash and pay at the counter before the service*. | Every method |
| **PromptPay QR code** | A PromptPay QR code with the order's amount already in it. | PromptPay only |

### PromptPay QR code

Choose **Customers Pay By: PromptPay** and **Handled By: PromptPay QR code**, then enter the
**PromptPay ID** the money goes to:

- a mobile number (10 digits), or
- a national ID or tax ID (13 digits), or
- an e-wallet ID (15 digits).

Spaces and dashes are fine. The customer scans the code and the amount is filled in for them.

> [!WARNING]
> A QR code does not confirm the payment by itself. Your staff still check that the money arrived, as with
> any other method.

## Cash and shipped orders

Cash can only be paid at a store. Set **Shipped Orders** to **Store pickup only** for cash, and for any
other method that needs the customer to be there. Customers then can't choose it for an order sent by home
delivery; they can only choose it when they pick up at a store, or book a service.

Your staff can still use such a method for an order they take at the counter, because the customer is
there to pay.

## Confirming a payment

Every payment starts as waiting. When a customer says they have paid, the order in **Sales** shows it,
with the payment slip if they uploaded one. Check that the money arrived, then mark the payment
**Received**. Mark it **Failed** if it didn't arrive, or **Void** if you no longer expect it.

## Changing or stopping a method

Click a method in the list, then **Edit**. To stop offering one, set its **Status** to **Inactive**.
Payment methods can't be deleted. Orders that already used it keep it.
