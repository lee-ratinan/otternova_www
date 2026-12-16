---
title: Sessions
description: Schedule your classes, courses and tours, with the dates they meet, who teaches and which rooms they use.
keywords: class, course, tour, workshop, session, schedule class, group session, teacher, timetable, recurring
order: 60
updated: 2026-12-06
---

A **session** is one run of a group service, on dates and times you set, such as *Thai Cooking, Saturday
10 January* or *Japanese Basic Course 1, starting 10 November*. Customers book a seat in a session, and
the seat covers the whole session.

A session meets in one or more **slots**. A one-morning workshop has one slot; a five-week course that
meets every Monday evening has five.

> [!NOTE]
> Classes and group sessions are part of the **Velocity** and **Quantum** plans; see
> [[plans-and-billing/choose-a-plan]].

## Before you start

You need:

1. A service with a variant on sale whose **Booking** is **Group**. Its **Duration** is the whole length of
   a session, and its **Capacity** the seats in one. See [[products-and-services/service-variants]].
2. A **physical store** to hold it in; see [[getting-started/setting-your-stores]].
3. People who perform the service at that store; see [[employees/stores-and-services]].
4. If the service needs rooms or equipment, resources of those types at that store; see
   [[business/resources]].

## Adding a session

Go to **Products and Services** → **Sessions** and click **Add Session**.

| Field | What to enter |
|---|---|
| **Service** * | The group variant. It cannot change once the session is added. |
| **Store** * | Where it is held. It cannot change once the session is added. |
| **Name** * | A name customers will recognise, such as *Japanese Basic Course 1 starting 10 Nov 2026 with Jiro Sensei*. |
| **Description** | Anything else customers should know about this run, such as what to bring. |
| **Capacity** | The most customers it takes. Left empty, it is the service's. |
| **Booking Closes** | When customers can no longer book, in the store's time. See [When booking closes](#when-booking-closes). |
| **Status** * | See [Status](#status). New sessions start as **Draft**. |

Under **Name and Description in Other Languages**, you can enter them in each language of your website;
see [[website/website-settings]].

## Slots

Under **Slots**, add the times the session meets, in the store's time. Pick the service and the store
first: they decide who and what a slot can hold.

1. Click **Add Slot**, and enter its **Date**, **Start** and **End**.
2. Under **Staff**, pick the people who run it. The form tells you how many each slot needs, from the
   variant's **Staff**.
3. Under **Resources**, pick the rooms or equipment it holds, if the service needs any.

To add more slots quickly:

- **Repeat Weekly** adds slots a week apart, at the same times and with the same people and resources.
  Enter how many more weeks.
- **Same Staff and Resources in Every Slot** copies the first slot's people and resources to all the
  others.

### The rules

- A slot ends after it starts, and lasts at most 24 hours. An end before the start is on the next day.
- The slots of a session cannot overlap.
- All the slots together cannot be longer than the service's **Duration**. The form shows how much is used,
  such as *The slots add up to 6h of the service's 10h*.
- A session can have up to 200 slots.
- Nobody and nothing can be in two sessions at once. A person or room already held by another session at
  that time is refused, with the session's name.
- Together, the rooms a slot holds must have space for the session's **Capacity**.

> [!TIP]
> Working hours and opening hours are not checked, so a class can run in the evening after the store
> closes. Make sure the people you pick are really free.

## Status

| Status | Means |
|---|---|
| **Draft** | Not offered yet. It may still be incomplete, such as missing people or rooms. |
| **Open** | Customers can book it. |
| **Closed** | Takes no more bookings. Customers who booked still attend. |
| **Cancelled** | The people and rooms of every slot are released. It can no longer be changed. |

An open or closed session needs at least one scheduled slot, with all the people and resources it needs.

> [!CAUTION]
> **Cancelled** cannot be undone. To stop taking bookings but still run the session, use **Closed**.

## When booking closes

Leave **Booking Closes** empty on a new session, and it is set for you from the service's booking notice,
before the first slot. With a notice of *1 day before, by 18:00* and a first slot on Saturday at 10:00,
booking closes on Friday at 18:00. See [[products-and-services/service-variants]].

If you empty it later, booking stays open until the first slot starts.

## Changing a session

Open the session from the list, then click **Edit**. You can change everything but the service and the
store.

- **Capacity** cannot go below the seats already booked.
- To drop a saved slot, set its **Status** to **Cancelled** and save. Its people and rooms are released.
  A saved slot cannot be removed; **Remove** only takes away a slot that has not been saved yet.

## The list of sessions

**Sessions** lists your sessions by when they start, with each one's **Service**, **Store**, **Starts**,
number of **Slots**, seats **Booked / Capacity** and **Status**. Under **Show**, pick **Upcoming**, **Past**
or **All**.

Sessions also appear on the **Calendar**, where everyone in your business can see them.
