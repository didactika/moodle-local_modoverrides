---
title: Gestionar excepciones con servicios web
summary: Cree, lea, cambie y elimine una excepción desde otro sistema con llamadas REST.
order: 10
---

Esta página es para desarrolladores de integraciones. Necesita una ficha (token) del administrador (consulte [Permitir que una integración gestione excepciones](page:guides/administrators/let-an-integration-manage-overrides)), el id del curso, el número ID o el id del módulo de la actividad y el id del usuario o del grupo.

Cada llamada es un `POST` a `https://your.moodle/webservice/rest/server.php` con `wstoken`, `moodlewsrestformat=json` y `wsfunction`.

1. Dé a un estudiante una fecha límite posterior en el foro con número ID `journal`:

```bash
curl https://your.moodle/webservice/rest/server.php \
  -d wstoken="$TOKEN" -d moodlewsrestformat=json \
  -d wsfunction=local_modoverrides_create_overrides \
  -d 'overrides[0][courseid]=12' -d 'overrides[0][idnumber]=journal' -d 'overrides[0][userid]=345' \
  -d 'overrides[0][settings][0][name]=cutoffdate' -d 'overrides[0][settings][0][value]=1804607999'
```

Devuelve el `cmid`, el `modname` y el `id` de la excepción.

2. Léala con `local_modoverrides_get_overrides`, con `courseid=12`, `idnumber=journal` y `userid=345`. Cada ajuste llega con su `value` y si es `inherited`.
3. Cámbiela con `local_modoverrides_update_overrides`, enviando solo los ajustes que cambian. El valor `inherit` deja de cambiar un ajuste.
4. Elimínela con `local_modoverrides_delete_overrides`, con `courseid`, la actividad y `userid` o `groupid` de cada excepción.

Las fechas son marcas de tiempo Unix, y `0` significa sin fecha. Cada función y sus parámetros están en [Servicios web](page:reference/web-services).
