---
id: UC-005
name: deleteOverride
title: Borrar una excepción
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Borrar una excepción

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteOverride/README.md) | [Diseño](../../../design/use-cases/deleteOverride/README.md) | [Implementación](../../../implementation/use-cases/deleteOverride/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverride/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Excepciones |
| Objetivo | Devolver a un usuario o grupo las fechas de la actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | Override, Extension, CalendarEvent |

## Contexto

La papelera de una excepción pide confirmación antes de borrarla.

Cómo se hace: [La página Excepciones](page:guides/teachers/overrides-page).

## Precondiciones

- El profesor tiene `local/modoverrides:manageoverrides` en un foro o un taller.
- El profesor tiene acceso a la excepción.

## Postcondiciones

- Éxito: La excepción, sus eventos y el rol que daba desaparecen; el borrado queda registrado.
- Fallo: La excepción se mantiene.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona la papelera de una excepción. | Pide confirmación nombrando al usuario o grupo. |
| 2 | Selecciona **Continuar**. | La borra, actualiza rol y calendario y vuelve a la lista. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El profesor no accede a su usuario o grupo. | Muestra un error. | Fin |
| A2 | 2 | El profesor cancela. | Vuelve a la lista. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |
| RN-008 | Una fecha con evento de calendario recibe uno para el usuario o el grupo, con prioridad. Sin fecha recibe un evento oculto. |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
