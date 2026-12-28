---
title: Manage overrides through web services
summary: Create, read, change and delete an override from another system with REST calls.
order: 10
---

This page is for developers of integrations. You need a token from the administrator (see [Let an integration manage overrides](page:guides/administrators/let-an-integration-manage-overrides)), the id of the course, the ID number or course module id of the activity and the id of the user or group.

Every call is a `POST` to `https://your.moodle/webservice/rest/server.php` with `wstoken`, `moodlewsrestformat=json` and `wsfunction`.

1. Give a student a later cut-off date in the forum with ID number `journal`:

```bash
curl https://your.moodle/webservice/rest/server.php \
  -d wstoken="$TOKEN" -d moodlewsrestformat=json \
  -d wsfunction=local_modoverrides_create_overrides \
  -d 'overrides[0][courseid]=12' -d 'overrides[0][idnumber]=journal' -d 'overrides[0][userid]=345' \
  -d 'overrides[0][settings][0][name]=cutoffdate' -d 'overrides[0][settings][0][value]=1804607999'
```

It returns the `cmid`, `modname` and `id` of the override.

2. Read it with `local_modoverrides_get_overrides`, giving `courseid=12`, `idnumber=journal` and `userid=345`. Each setting comes with its `value` and whether it is `inherited`.
3. Change it with `local_modoverrides_update_overrides`, sending only the settings that change. The value `inherit` stops overriding a setting.
4. Delete it with `local_modoverrides_delete_overrides`, giving `courseid`, the activity and `userid` or `groupid` for each override.

Dates are Unix timestamps, and `0` means no date. Each function and its parameters are in [Web services](page:reference/web-services).
