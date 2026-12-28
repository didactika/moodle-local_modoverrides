---
id: UC-002
name: createOverride
title: Añadir una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Añadir una excepción — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createOverride/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createOverride/README.md) | [Implementación](../../../implementation/use-cases/createOverride/README.md) | [Pruebas](../../../implementation/use-cases/createOverride/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createOverride/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateOverrideView | frontera | La página que usa el actor. |
| OverrideController | control | Valida y guarda la excepción. |
| ExtensionController | control | Decide quién tiene ahora el rol y lo da o lo quita. |
| CalendarEventController | control | Mantiene un evento de calendario por cada fecha de una excepción. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El formulario lanza `usersnone` o `groupsnone`. |
| A2 | `validate_data` devuelve los errores. |
| A3 | La vista se recarga sin llamar a un control. |
| A4 | La vista no envía nada. |
| A5 | `getIneffectiveDates` sobre los datos guardados. |
| A6 | La vista sigue como en `duplicateOverride`. |

## Colaboración

![Colaboración](./collaboration.svg)
