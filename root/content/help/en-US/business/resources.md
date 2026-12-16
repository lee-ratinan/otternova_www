---
title: Resources
description: Add the real rooms and equipment at each store, set how many customers each holds, and take one out of service.
keywords: room, equipment, bed, chair, capacity, out of service, double booking, overbooked
order: 20
updated: 2026-12-05
---

A **resource** is one real room or piece of equipment at one store, such as rooms 101, 102 and 103 of your
Bangkok store. Each resource is of a [[business/resource-types|resource type]], such as *Massage Room*.
OtterNova holds a free resource for each booking of a service that needs its type.

> [!IMPORTANT]
> Add your resource types first. A resource must be of a type, and the type decides which services can use
> it. See [[business/resource-types]].

## Adding a resource

Go to **Business** → **Resources** and click **Add New Resource**.

| Field | What to enter |
|---|---|
| **Store** * | The store the resource is at. Only **physical** stores can have resources. |
| **Resource Type** * | The kind of resource. Only active types are listed. |
| **Name** * | What your team calls it, such as the room number *101*. Each resource of a type at a store needs its own name. |
| **Capacity** * | How many customers it holds at once: 1 for a massage room, 2 for a couples room, 20 for a studio. |
| **Status** * | **Active**, or **Inactive** when it is out of service. |
| **Order** * | Which free resource is picked first. Lower numbers come first. |

Save the form.

> [!WARNING]
> The **Store** and **Resource Type** can't be changed once the resource is added. If you chose the wrong
> one, make the resource inactive and add a new one.

The resource name is not translated. It is for your team, and it shows in the calendar next to the type.

> [!TIP]
> To add several resources to one store or type, open the type from **Resource Types** and click
> **Open Resources**. The list shows only that type, and **Add New Resource** starts with the type chosen.

## How a resource is picked for a booking

When a customer books a service that needs a resource type, OtterNova looks at that type's resources at the
store of the booking, and picks one that:

- is **Active**, and its type is active too.
- is free from the start of the booking to its end, plus the type's turnover time.
- has a **Capacity** big enough for its share of the customers.

If more than one is free, the one with the lowest **Order** is picked, then by name. The booking holds the
resource, and you can see which one in the **Calendar**.

### Capacity

Capacity matters when one booking is for more than one customer. A booking for 2 customers that needs
1 *Massage Room* only takes a room with a capacity of 2 or more. If the service needs 2 *Massage Rooms*
instead, each room takes 1 customer, so rooms with a capacity of 1 will do.

> [!NOTE]
> Capacity does not let one resource hold two bookings at once. A studio with a capacity of 20 is held by
> one booking at a time. For a class that many customers book, use a session and choose its resources there.

### Sessions

For a session (a class), you choose which resources each of its slots holds when you schedule it, from the
resources at its store that the service needs. The rules about being free still apply.

## The list of resources

**Resources** lists the resources of all your stores, by store, type and order, with each one's
**Capacity**, **Status** and **Order**. Click a resource to open it, then **Edit** to change its name,
capacity, status or order.

## Taking a resource out of service

Resources can't be deleted. When a room is being repaired, or a kit is broken or sold, set its **Status**
to **Inactive**:

- It is never held by a new booking.
- Bookings that already hold it keep it. Move them yourself if the resource can't be used.
- It still counts in **Resources (active / all)** on the type, as one of *all*.

Set it back to **Active** when it can be used again.

> [!CAUTION]
> If the active resources of a type at a store drop below the **Quantity** a service needs, that service
> can't be booked at that store at all until you add or reactivate one.
