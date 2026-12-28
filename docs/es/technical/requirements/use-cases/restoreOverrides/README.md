---
id: UC-017
name: restoreOverrides
title: Restaurar una actividad con sus excepciones
actor: Teacher
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-016
includes:
extends:
entryPoints:
interface: api
---

# UC-017 Restaurar una actividad con sus excepciones

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/restoreOverrides/README.md) | [Diseño](../../../design/use-cases/restoreOverrides/README.md) | [Implementación](../../../implementation/use-cases/restoreOverrides/README.md) | [Pruebas](../../../implementation/use-cases/restoreOverrides/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Datos del sitio |
| Objetivo | Recuperar las excepciones, aplicadas y con sus fechas movidas con el curso. |
| Tipo | Secundario, no esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-016 |
| Entidades del dominio | Override, OverrideDate, Extension, CalendarEvent |

## Contexto

La restauración de Moodle entrega cada excepción al plugin.

Cómo se hace: [Solución de problemas](page:guides/troubleshooting).

## Precondiciones

- La copia contiene excepciones.

## Postcondiciones

- Éxito: La actividad restaurada tiene sus excepciones, roles y eventos.
- Fallo: La excepción queda fuera.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Restaura la copia. | Crea cada excepción con el usuario o grupo nuevo y mueve sus fechas. |
| 2 |  | Las aplica cuando el curso está restaurado. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El usuario no se restauró o no hay datos de usuarios. | Omite la excepción de usuario. | Paso 2 |
| A2 | 1 | El grupo no se restauró. | Omite la excepción de grupo. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Una excepción es de un usuario o de un grupo, nunca de ambos, y cada usuario o grupo tiene como máximo una en cada actividad. |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
