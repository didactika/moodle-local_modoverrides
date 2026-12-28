---
id: UC-004
name: duplicateOverride
title: Copiar una excepción a otro
actor: Teacher
package: Overrides
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-004 Copiar una excepción a otro

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/duplicateOverride/README.md) | [Diseño](../../../design/use-cases/duplicateOverride/README.md) | [Implementación](../../../implementation/use-cases/duplicateOverride/README.md) | [Pruebas](../../../implementation/use-cases/duplicateOverride/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Excepciones |
| Objetivo | Dar las fechas de una excepción a otro usuario o grupo. |
| Tipo | Secundario, no esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Override, OverrideDate |

## Contexto

El icono de copiar abre el formulario con las mismas fechas y sin usuario ni grupo. La copia de una de grupo es de grupo.

Cómo se hace: [La página Excepciones](page:guides/teachers/overrides-page).

## Precondiciones

- El profesor tiene `local/modoverrides:manageoverrides` en un foro o un taller.
- El profesor tiene acceso a la excepción que copia.

## Postcondiciones

- Éxito: Existe una segunda excepción con las mismas fechas.
- Fallo: No se guarda nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el icono de copiar de una excepción. | Muestra sus fechas y pide otro usuario o grupo. |
| 2 | Elige a quién y selecciona **Guardar**. | Guarda una excepción nueva y la aplica. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No queda usuario o grupo que elegir. | Muestra un error. | Fin |
| A2 | 2 | El elegido ya tiene excepción o las fechas son erróneas. | Muestra los errores en el formulario. | Paso 2 |
| A3 | 2 | El profesor cancela. | Vuelve a la lista. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Una excepción es de un usuario o de un grupo, nunca de ambos, y cada usuario o grupo tiene como máximo una en cada actividad. |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
