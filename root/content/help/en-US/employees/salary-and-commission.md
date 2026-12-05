---
title: Salary and commission
description: Record each person's salary, set how your business pays commission, and see what everyone earns in a pay period.
order: 50
updated: 2026-12-05
---

OtterNova works out what each person earns from two parts:

- a **salary**, a fixed amount per week, half-month or month, and
- **commission** on the services they perform, at the rates set on their page.

It shows the result in the **Salary and commission** report. OtterNova does not pay anyone: use the
report to pay your people your own way.

## Pay periods

| Period | Runs |
|---|---|
| **Weekly** | Monday to Sunday |
| **Semi-monthly** | The 1st to the 15th, and the 16th to the month's end |
| **Monthly** | The whole month |

## Commission settings for the business

Owners and managers set how your business pays commission under **Business** → **Commission**:

| Setting | What it does |
|---|---|
| **Commission** | **On** or **Off**. Off keeps everyone's rates, but no commission is earned |
| **Period** | The period each person's sales are added up over, and checked against the threshold |
| **Threshold** | The sales a person must reach in a period to earn any commission. 0 for none |

Someone whose sales in a period are below the threshold earns **no** commission for it. Once they reach it,
they earn commission on **all** their sales in that period, not only on the part above it.

A person can have their own threshold instead of the business's, set on their page under
**Services and Commission**. Each person's rates for each service are set there too. See
[[employees/stores-and-services]].

## Recording a salary

Go to **Employees** → **Staff Assignment** and click the person.

### The first salary

Enter the person's base salary under **Change Salary**:

1. **Amount**, in your business's currency.
2. **Paid**: Weekly, Semi-monthly or Monthly. This is the person's pay cycle.
3. **Effective Date**: the day it starts.
4. Leave **End Date** empty while it is the current salary.
5. Click **Add Salary**.

For someone on commission only, add no salary.

### A raise or another change

Add a **new** salary under **Change Salary**, with the date it starts. The current salary ends the day
before by itself, and the old one stays in the **Salary History**.

### Correcting a mistake

To fix a mistake in the latest salary, change it under **Latest Salary** instead.

> [!TIP]
> Always add a new salary for a raise, rather than correcting the latest one. The history then shows what
> the person was paid and when, and past pay periods stay right.

## The Salary and commission report

Only owners can see it: **Salary and commission** in the main menu.

1. Choose the pay cycle: **Monthly**, **Semi-monthly** or **Weekly**.
2. It opens at the current period. Use **Previous period** and **Next period**, or pick **A day in the
   period** and click **Show**.

Each person is in the pay cycle of their salary; someone on commission only is in the cycle of the
business's commission period. For each person the report shows their **Salary**, **Services performed**,
**Commission** and **Total**, with a total row at the bottom.

| Mark | Meaning |
|---|---|
| **Pro rata** | They joined, left or changed salary during the period, so they get part of it: the salary × the days covered ÷ the days in the period |
| **Below threshold** | Their sales did not reach the threshold, so no commission is paid for the period |
| **No salary** | No salary record covers the period |

Click a person for their **Breakdown**: each service they performed, the customer, the amount, their
share and what they earned.

### How a service's commission is shared

- The amount is the line's price **after** its discount and **without** tax.
- When a session has several time slots or several people working it, the amount is shared evenly between
  them.
- A fixed rate is paid per unit booked, shared the same way.
- The report uses each person's **current** rates.

Click **Export** for everyone's pay in the period as a table to print on A4.
