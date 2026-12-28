---
id: UC-003
name: editOverride
title: Cambiar una excepción
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Cambiar una excepción

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/editOverride/README.md) | [Diseño](../../../design/use-cases/editOverride/README.md) | [Implementación](../../../implementation/use-cases/editOverride/README.md) | [Pruebas](../../../implementation/use-cases/editOverride/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Excepciones |
| Objetivo | Cambiar las fechas de un usuario o grupo que ya tiene una excepción. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003 |
| Entidades del dominio | Override, OverrideDate, Extension, CalendarEvent |

## Contexto

El lápiz de una excepción en la lista abre su formulario; el usuario o grupo no se puede cambiar.

Cómo se hace: [Añadir o cambiar una excepción](page:guides/teachers/add-an-override).

## Precondiciones

- El profesor tiene `local/modoverrides:manageoverrides` en un foro o un taller.
- La excepción existe y el profesor tiene acceso a su usuario o grupo.

## Postcondiciones

- Éxito: La excepción tiene las fechas nuevas, aplicadas al momento.
- Fallo: La excepción queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el lápiz de una excepción. | Muestra sus fechas, y las de la actividad donde no fija. |
| 2 | Cambia fechas y selecciona **Guardar**. | Sustituye sus fechas, actualiza rol y calendario y vuelve a la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El profesor no accede a su usuario o grupo. | Muestra un error. | Fin |
| A2 | 2 | Las fechas nuevas no son válidas. | Muestra los errores en el formulario. | Paso 2 |
| A3 | 2 | El profesor cancela. | Vuelve a la lista. | Fin |
| A4 | 2 | El profesor vuelve a los valores de la actividad. | Los carga; nada se guarda hasta **Guardar**. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | Solo se conservan las fechas distintas de las de la actividad, y al menos una debe serlo. Una fecha 0 significa sin fecha. |
| RN-007 | Las fechas se comprueban como las comprueban los ajustes de la actividad, con la fecha de la actividad donde la excepción no fija ninguna. |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
