---
title: Which dates a student gets
summary: An override only gives more time, a user override wins over the groups, group overrides combine, and teachers are never affected.
order: 10
---

## An override only gives more time

An override can extend the dates of an activity, never restrict them. Everyone can post in a forum until its cut-off date, so a forum override only takes effect after it: the student keeps posting until their own cut-off date, or with no limit if their override has none. In a workshop, an override lets the student submit or assess outside the workshop dates, while the workshop is in the phase that allows it.

| Date of the override | It gives more time when |
|---|---|
| Forum **Cut-off date** | It is later than the forum cut-off date |
| Forum **Allow posting from** | The forum has a cut-off date, and the start is not earlier than it: before it, everyone can post |
| Forum **Due date** | Always: it only changes the date the student sees, and posting is still allowed after it |
| Workshop start dates | They are earlier than the dates of the workshop |
| Workshop deadlines | They are later than the dates of the workshop, and the workshop is still in that phase |

A date that would give less time is still saved, but it has no effect: the teacher sees a warning when saving it and an icon next to it in the list of overrides. See [Warnings about dates with no effect](page:guides/teachers/add-an-override#warnings-about-dates-with-no-effect).

To close a forum for everyone except some students or groups, set the forum cut-off date in the past and add overrides for them.

## A user override wins

When a student has a user override, its dates apply. The dates it does not set come from the student's groups, and the ones no group sets come from the activity.

## Group overrides combine

A student in several groups with overrides gets the earliest start and the latest end of them. No end date wins over any date, so a group override without a cut-off date lets the student post with no limit.

## Teachers are never affected

Users who can view or manage the overrides (`local/modoverrides:viewoverrides` or `local/modoverrides:manageoverrides`) and site administrators already act outside the activity dates, so their overrides are not applied. An override of a user who can not take part in the activity, for example because an access restriction hides it from them, has no effect either. In the list of user overrides, their overrides are dimmed and marked with an asterisk, with a note under the list.
