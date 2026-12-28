---
id: UC-016
name: backupOverrides
title: Incluir las excepciones de una actividad en una copia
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

# UC-016 Incluir las excepciones de una actividad en una copia

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/backupOverrides/README.md) | [Diseño](../../../design/use-cases/backupOverrides/README.md) | [Implementación](../../../implementation/use-cases/backupOverrides/README.md) | [Pruebas](../../../implementation/use-cases/backupOverrides/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Profesor |
| Paquete | Datos del sitio |
| Objetivo | Tener las excepciones dentro de la copia de seguridad de la actividad. |
| Tipo | Secundario, no esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-016 |
| Entidades del dominio | Override, OverrideDate, Activity |

## Contexto

La copia de seguridad de Moodle pide al plugin los datos de cada foro y taller.

Cómo se hace: [Solución de problemas](page:guides/troubleshooting).

## Precondiciones

- El profesor puede hacer copia de la actividad o de su curso.

## Postcondiciones

- Éxito: La copia contiene las excepciones de grupo, y las de usuario si incluye datos de usuarios.
- Fallo: La copia no contiene excepciones.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Ejecuta la copia. | Añade las excepciones y sus fechas a los datos de cada actividad. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La copia no lleva datos de usuarios. | Añade solo las de grupo. | Fin |
| A2 | 1 | La actividad no es un foro ni un taller. | No añade nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Una excepción es de un usuario o de un grupo, nunca de ambos, y cada usuario o grupo tiene como máximo una en cada actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
