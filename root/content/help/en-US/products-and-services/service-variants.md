---
title: Service variants
description: Add the versions of a service customers book, each with its length, appointment or group booking, staff, capacity, price and booking window.
keywords: service, duration, length, appointment, booking, group booking, capacity, price, booking window, staff, how far ahead
order: 50
updated: 2026-12-06
---

A service's **variants** are the versions customers book, such as a *60 min* and a *90 min* massage, or a
*private* and a *group* yoga lesson. Each has its own price. You add them in the **Variants** part of the
service form; see [[products-and-services/add-a-product-or-service]].

## Appointment or group

Each variant is booked one of two ways:

| Booking | How customers book | Good for |
|---|---|---|
| **Appointment** | The customer picks any free time, and the booking is theirs alone. | Massages, haircuts, consultations |
| **Group** | You schedule a [[products-and-services/sessions|session]] on set dates and times, and many customers book a seat in it. | Classes, courses, workshops, tours |

A service can have both, such as a private yoga lesson by appointment and a group class.

> [!NOTE]
> Classes and group sessions are part of the **Velocity** and **Quantum** plans; see
> [[plans-and-billing/choose-a-plan]].

## Options

Under **Options**, you can pick [[products-and-services/variant-options|variant options]] the variants
differ by, such as *Add-on* with the choices *No add-on* and *Hot stones*. Every variant of the service uses
the same options.

Options are not needed: a service's variants can differ by their length and booking type alone.

## Adding a variant

Click **Add Variant** for each version, and fill in its row:

| Column | What to enter |
|---|---|
| A choice of each option | Only when the service has options. |
| **SKU** | Your own code, such as *AROMA-90*. Up to 64 characters. Each SKU can be used only once in your business. |
| **Price** * | 0 or more, with up to 2 decimals, in your business's currency. |
| **Compare-at Price** | Optional. A higher, usual price, to show the price is a deal. It must be higher than **Price**. |
| **Duration** * | How long it takes, in hours (**hr**) and minutes (**min**). At least 1 minute. For a group, the whole length of a session, all its slots together. |
| **Booking** | **Appointment** or **Group**. |
| **Staff** | How many people one booking needs, from 1 to 255. Usually 1; 2 for a four-hands massage. |
| **Capacity** | See [Capacity](#capacity). |
| **Status** | **On Sale**, or **Off Sale** to stop taking bookings for this variant. |

No two variants can have the same length, booking type and choices. A new variant starts with the booking of
the one above it; fill in its length.

Save the form when the rows are done.

> [!IMPORTANT]
> Variants cannot be deleted once saved. To stop selling one, set it to **Off Sale**. **Remove** only takes
> away a row that has not been saved yet.

How many variants a service can have depends on your plan: 2 on Free, 10 on Boost, 15 on Velocity and 30 on
Quantum.

### Capacity

**Capacity** means a different thing for each booking type:

- **Appointment**: how many customers one booking is for. Leave it empty for 1; enter 2 for a couples
  massage. Each customer gives their name at checkout, and the rooms held must have space for them all;
  see [[business/resources]].
- **Group**: the most customers in one session. It is required, and it can be fewer than the room holds.
  Each session can change it; see [[products-and-services/sessions]].

## Booking window

Under each variant's row, **Booking window** sets how far ahead customers can book it online, and how much
notice it needs:

- **Business default**: the one in your business details, shown beside it; see
  [[getting-started/setting-your-business]].
- **Its own**: one for this variant only:
  - **Days Ahead**: how far ahead customers can book.
  - **Notice**: how late they can still book, in **minutes before** the start, or in **days before** by a
    time (**Book By**). For example, *1 day before, by 18:00*.

For a group variant, the notice sets when booking a new session closes, before its first slot. Each session
can change that time.

> [!TIP]
> Give a long treatment more notice than a short one, such as 1 day for a 3-hour spa package but 30
> minutes for a 30-minute foot massage.

## Who and what a booking needs

A customer can only book a time when enough people and rooms are free. Set these up once the service is
saved:

- **People**: who performs the service, at which store. See [[employees/stores-and-services]].
- **Rooms and equipment**: the **Resources Needed** card on the saved service. See
  [[business/resource-types]].

## An example

An *Aromatherapy Massage* with no options:

| Duration | Booking | Staff | Capacity | Price | Status |
|---|---|---|---|---|---|
| 1 hr 0 min | Appointment | 1 | | 900.00 | On Sale |
| 1 hr 30 min | Appointment | 1 | | 1,200.00 | On Sale |

A couples massage of the same length can't be a third row here, as it would have the same length and booking
as the second. Make it a service of its own, or give the service an option such as *Guests* with the choices
*1 person* and *2 people*:

| Guests | Duration | Booking | Staff | Capacity | Price |
|---|---|---|---|---|---|
| 1 person | 1 hr 30 min | Appointment | 1 | | 1,200.00 |
| 2 people | 1 hr 30 min | Appointment | 2 | 2 | 2,300.00 |

A *Thai Cooking* class:

| Duration | Booking | Staff | Capacity | Price | Status |
|---|---|---|---|---|---|
| 3 hr 0 min | Group | 1 | 12 | 1,500.00 | On Sale |

Its dates and times are set in [[products-and-services/sessions]].
