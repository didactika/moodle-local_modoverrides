---
id: UC-015
name: repairCalendarEvents
title: Reparar los eventos de calendario de las excepciones
actor: System, Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-015
includes:
extends:
entryPoints:
interface: api
---

# UC-015 Reparar los eventos de calendario de las excepciones

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/repairCalendarEvents/README.md) | [Diseño](../../../design/use-cases/repairCalendarEvents/README.md) | [Implementación](../../../implementation/use-cases/repairCalendarEvents/README.md) | [Pruebas](../../../implementation/use-cases/repairCalendarEvents/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema, Planificador |
| Paquete | Mantenimiento |
| Objetivo | Mantener un evento correcto por fecha cuando la actividad reescribe sus eventos. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-015 |
| Entidades del dominio | CalendarEvent, Override, Activity |

## Contexto

Los módulos buscan sus eventos solo por actividad, así que pueden cambiar los de una excepción como si fueran suyos.

Cómo se hace: [Solución de problemas](page:guides/troubleshooting).

## Precondiciones

- La actividad tiene excepciones.

## Postcondiciones

- Éxito: Los eventos son los que las excepciones deben tener.
- Fallo: La comprobación horaria lo reintenta.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | El módulo cambia un evento de calendario, o empieza la tarea horaria. | Encola o ejecuta la comprobación de la actividad. |
| 2 |  | Compara los eventos y, si difieren, vuelve a crear los del módulo y los de las excepciones. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | Los eventos ya están bien. | No cambia nada. | Fin |
| A2 | 1 | El cambio lo hizo el propio plugin. | Lo ignora. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-008 | Una fecha con evento de calendario recibe uno para el usuario o el grupo, con prioridad. Sin fecha recibe un evento oculto. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
