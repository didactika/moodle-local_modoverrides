---
id: UC-001
name: openOverrides
title: Ver las excepciones de una actividad
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Ver las excepciones de una actividad

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openOverrides/README.md) | [Diseño](../../../design/use-cases/openOverrides/README.md) | [Implementación](../../../implementation/use-cases/openOverrides/README.md) | [Pruebas](../../../implementation/use-cases/openOverrides/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Excepciones |
| Objetivo | Saber quién tiene otras fechas en una actividad y cuáles. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-001 |
| Entidades del dominio | Override, OverrideDate, Activity |

## Contexto

**Excepciones**, en el menú de un foro o de un taller, muestra las excepciones de usuario; un selector cambia a las de grupo.

Cómo se hace: [La página Excepciones](page:guides/teachers/overrides-page).

## Precondiciones

- El profesor tiene `local/modoverrides:viewoverrides` o `local/modoverrides:manageoverrides` en la actividad.

## Postcondiciones

- Éxito: Se muestra la lista y no cambia nada.
- Fallo: No se muestra nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Excepciones** en la actividad. | Muestra las excepciones de usuario con las fechas que fija cada una. |
| 2 | Cambia a **Excepciones de grupo**. | Muestra las excepciones de grupo. |
| 3 |  | Marca las fechas sin efecto y atenúa a los usuarios no afectados; ofrece los cambios solo a quien puede gestionar. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La actividad es un cuestionario, una tarea o una lección. | Redirige a la página de excepciones de Moodle. | Fin |
| A2 | 1 | La actividad no admite excepciones. | Muestra un error. | Fin |
| A3 | 2 | No hay grupos accesibles o ningún usuario puede participar. | Lo indica y desactiva el botón de añadir. | Fin |
| A4 | 1 | Grupos separados, sin acceso a todos. | Muestra solo los grupos y usuarios a los que accede el profesor. | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | Solo se conservan las fechas distintas de las de la actividad, y al menos una debe serlo. Una fecha 0 significa sin fecha. |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
