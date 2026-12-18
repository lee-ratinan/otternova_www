---
title: Resource types
description: Name the kinds of room or equipment your services need besides a person, and tell each service what it needs.
keywords: room, equipment, bed, chair, resource, double booking, treatment room
order: 10
updated: 2026-12-05
---

A **resource** is something a booking holds besides a person: a massage room, a hair-wash basin, a
hot-stone kit. A **resource type** is the kind of resource, such as *Massage Room*. You define each type
once for your whole business, then add the real rooms or kits of that type at each store in
[[business/resources]].

When a service needs a type, a customer can only book a time when a person **and** enough resources of
that type are free at the store. Two therapists can't be booked at 10:00 if the store has one free room.

> [!TIP]
> You only need resource types if a room or piece of equipment limits how many bookings you can take at
> once. If your people are the only limit, skip this page.

## Adding a resource type

Go to **Business** → **Resource Types** and click **Add New Resource Type**.

| Field | What to enter |
|---|---|
| **Name** * | The kind of resource, such as *Massage Room* or *Hot-stone Kit*. Each type in your business needs its own name. |
| **Description** | Optional notes about the type. |
| **Turnover Time (minutes)** * | Time after each booking before the resource can be booked again, such as cleaning a room. Enter 0 for none, up to 1440 (one day). |
| **Status** * | **Active** or **Inactive**. See [Making a type inactive](#making-a-type-inactive). |

Under **Name and Description in Other Languages**, you can enter the name and description in each language
of your website. Where a language is left empty, the name above is shown. These fields only appear once
your website has languages; see [[website/website-settings]].

Save the form. The type opens, and you can now add resources of this type.

### Turnover time

Turnover time is added to the end of every booking that holds a resource of this type. With a 60-minute
massage and a 15-minute turnover, a room booked at 10:00 is free again at 11:15, not 11:00.

The person who performed the service is not held during the turnover. Only the resource is.

## The list of types

**Resource Types** lists your types by name, with:

- **Status**: Active or Inactive.
- **Turnover Time (minutes)**.
- **Resources (active / all)**: how many resources of the type are active, and how many there are across
  all your stores.
- **Services**: how many services need the type.

Click a type to open it. Under **Resources of This Type**, click **Open Resources** to see its resources.
To change the type, click **Edit**.

## Telling a service what it needs

A resource type does nothing until a service needs it.

1. Go to **Products and Services** and open a saved service. (Products never need resources.)
2. In the **Resources Needed** card, check each type the service needs.
3. Under **Quantity**, enter how many of that type one booking holds, from 1 to 255.
4. Save the card.

**Available** shows how many active resources of the type you have across all your stores.

The quantity is per booking, not per customer:

| Service | Needs | Why |
|---|---|---|
| Aromatherapy massage | 1 × *Massage Room* | One room for one customer |
| Couples massage for 2 | 1 × *Massage Room* | One room that holds 2 at once (see **Capacity** in [[business/resources]]) |
| Couples massage for 2 | 2 × *Massage Bed* | Two beds for one customer each |
| Hot-stone massage | 1 × *Massage Room* and 1 × *Hot-stone Kit* | A service can need more than one type |

The needs are on the service, so all its variants, such as 60 and 90 minutes, need the same.
To stop a service needing a type, uncheck it and save.

> [!WARNING]
> A service that needs a type can only be booked at a store that has enough **active** resources of that
> type. Add the resources at every store where you offer the service, or customers will see no free times
> there.

## Making a type inactive

Resource types can't be deleted. To stop using one, set its **Status** to **Inactive**:

- Its resources are no longer offered, so a service that still needs it **can't be booked**.
- It can't be added to a service, and new resources can't be of this type.
- Bookings that already held its resources keep them.

Uncheck the type on its services first, unless you mean to stop those services being booked. Set it back to
**Active** to use it again.
