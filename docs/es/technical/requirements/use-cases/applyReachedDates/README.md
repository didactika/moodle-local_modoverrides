---
id: UC-012
name: applyReachedDates
title: Aplicar las fechas que se alcanzan
actor: Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: api
---

# UC-012 Aplicar las fechas que se alcanzan

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/applyReachedDates/README.md) | [Diseño](../../../design/use-cases/applyReachedDates/README.md) | [Implementación](../../../implementation/use-cases/applyReachedDates/README.md) | [Pruebas](../../../implementation/use-cases/applyReachedDates/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Planificador |
| Paquete | Mantenimiento |
| Objetivo | Empezar y acabar las ampliaciones cuando llegan sus fechas, aunque nadie abra la actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-012 |
| Entidades del dominio | Extension, DateWindow, Override |

## Contexto

La tarea **Aplicar excepciones de actividad** se ejecuta cada minuto.

Cómo se hace: [Añadir o cambiar una excepción](page:guides/teachers/add-an-override).

## Precondiciones

- El cron se ejecuta.

## Postcondiciones

- Éxito: Toda actividad con una fecha alcanzada desde la última ejecución tiene los roles correctos.
- Fallo: La siguiente ejecución vuelve a cubrir el periodo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea. | Encuentra las actividades con una fecha de excepción, o de actividad relevante, desde la última sincronización. |
| 2 |  | Da y quita el rol en cada una y anota la hora. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | La ejecución falla. | No anota la hora. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |
| RN-006 | El rol nunca se da a quien no está matriculado, a quien puede ver o gestionar las excepciones ni a un administrador del sitio. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
