---
id: UC-002
name: createOverride
title: Añadir una excepción
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Añadir una excepción

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createOverride/README.md) | [Diseño](../../../design/use-cases/createOverride/README.md) | [Implementación](../../../implementation/use-cases/createOverride/README.md) | [Pruebas](../../../implementation/use-cases/createOverride/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Excepciones |
| Objetivo | Dar a un usuario o a un grupo sus propias fechas en una actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-002 |
| Entidades del dominio | Override, OverrideDate, DateWindow, Extension, CalendarEvent |

## Contexto

**Agregar excepción de usuario** o **de grupo** abre un formulario con las fechas de la actividad.

Cómo se hace: [Añadir o cambiar una excepción](page:guides/teachers/add-an-override).

## Precondiciones

- El profesor tiene `local/modoverrides:manageoverrides` en un foro o un taller.

## Postcondiciones

- Éxito: La excepción queda guardada, aplicada al momento y anotada en los registros.
- Fallo: No se guarda nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Agregar excepción de usuario** o **de grupo**. | Pide el usuario o el grupo y muestra las fechas de la actividad. |
| 2 | Elige a quién, cambia fechas y selecciona **Guardar**. | Las comprueba y guarda las que difieren. |
| 3 |  | Da o quita el rol, actualiza el calendario y vuelve a la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No queda usuario o grupo que elegir. | Muestra un error con un enlace a la lista. | Fin |
| A2 | 2 | Las fechas son erróneas, ninguna difiere o ya hay una excepción. | Muestra los errores en el formulario. | Paso 2 |
| A3 | 2 | El profesor selecciona **Volver a los valores de la actividad**. | Vuelve a cargar las fechas de la actividad. | Paso 2 |
| A4 | 2 | El profesor cancela. | Vuelve a la lista. | Fin |
| A5 | 3 | Una fecha no da más tiempo. | La guarda y avisa de cuál y por qué. | Paso 3 |
| A6 | 2 | El profesor selecciona **Guardar e introducir otra excepción**. | Guarda y abre de nuevo el formulario como copia. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Una excepción es de un usuario o de un grupo, nunca de ambos, y cada usuario o grupo tiene como máximo una en cada actividad. |
| RN-002 | Solo se conservan las fechas distintas de las de la actividad, y al menos una debe serlo. Una fecha 0 significa sin fecha. |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |
| RN-007 | Las fechas se comprueban como las comprueban los ajustes de la actividad, con la fecha de la actividad donde la excepción no fija ninguna. |
| RN-008 | Una fecha con evento de calendario recibe uno para el usuario o el grupo, con prioridad. Sin fecha recibe un evento oculto. |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
