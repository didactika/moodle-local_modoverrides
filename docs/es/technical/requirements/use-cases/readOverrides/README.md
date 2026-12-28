---
id: UC-008
name: readOverrides
title: Leer las excepciones de una actividad desde otro sistema
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: api
---

# UC-008 Leer las excepciones de una actividad desde otro sistema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/readOverrides/README.md) | [Diseño](../../../design/use-cases/readOverrides/README.md) | [Implementación](../../../implementation/use-cases/readOverrides/README.md) | [Pruebas](../../../implementation/use-cases/readOverrides/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Integración |
| Paquete | Servicios web |
| Objetivo | Conocer las excepciones de una actividad, en cualquiera de los cinco tipos. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-008 |
| Entidades del dominio | Override, OverrideDate, Activity |

## Contexto

`local_modoverrides_get_overrides` lee foros y talleres de las tablas del plugin, y cuestionarios, tareas y lecciones de las de Moodle.

Cómo se hace: [Gestionar excepciones por servicios web](page:guides/developers/manage-overrides-through-web-services).

## Precondiciones

- El usuario que llama puede ver o gestionar las excepciones de la actividad y tiene un token de un servicio con la función.

## Postcondiciones

- Éxito: Se devuelven las excepciones de los usuarios y grupos accesibles, con todos los ajustes y si son heredados.
- Fallo: Se devuelve un error y nada cambia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Indica el curso, la actividad y opcionalmente un usuario o grupo. | Encuentra la actividad y comprueba la capacidad. |
| 2 |  | Devuelve cada excepción con sus ajustes; la contraseña de la actividad solo a quien puede gestionar. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Se indican un usuario y un grupo. | Devuelve un error. | Fin |
| A2 | 1 | Se indican los dos o ninguno de `cmid` e `idnumber`, o el número ID no es de una sola actividad. | Devuelve un error. | Fin |
| A3 | 1 | La actividad no admite excepciones. | Devuelve `wsmodulenotsupported`. | Fin |
| A4 | 1 | El usuario no tiene la capacidad. | Devuelve un error de permisos. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
