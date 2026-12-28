---
title: Permitir que una integración gestione excepciones
summary: Dé a un sistema externo una ficha (token) para leer y cambiar excepciones con servicios web.
order: 20
---

Esta página es para administradores del sitio.

La cuenta de la integración necesita `webservice/rest:use`, acceso a los cursos y la capacidad de gestionar excepciones de cada tipo de actividad con el que trabaje. Consulte [Servicios web](page:reference/web-services).

1. En **Administración del sitio > General > Opciones avanzadas**, active **Habilitar servicios web**.
2. En **Administración del sitio > Servidor > Servicios web > Administrar protocolos**, habilite **REST**.
3. En **Administración del sitio > Servidor > Servicios web > Servicios externos**, añada un servicio, habilítelo, limítelo a usuarios autorizados y añada la cuenta.
4. En las **Funciones** del servicio, añada las cuatro funciones `local_modoverrides`.

![Las funciones de un servicio externo para las excepciones: las cuatro funciones del plugin](asset:es/service-functions.png)

5. En **Administración del sitio > Servidor > Servicios web > Administrar fichas (tokens)**, cree una ficha. Elija el **Usuario** (1) y el **Servicio** (2) y pulse **Guardar cambios** (3).

![El formulario para crear una ficha con el usuario (1), el servicio (2) y Guardar cambios (3)](asset:es/token.png)

1. El usuario de la integración (1).
2. El servicio que ha creado (2).
3. Guarde la ficha (3).

Guarde la ficha en secreto. Después siga [Gestionar excepciones con servicios web](page:guides/developers/manage-overrides-through-web-services).
