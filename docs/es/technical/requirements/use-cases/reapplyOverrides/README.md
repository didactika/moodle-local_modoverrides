---
id: UC-013
name: reapplyOverrides
title: Volver a aplicar las excepciones tras un cambio
actor: System
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: api
---

# UC-013 Volver a aplicar las excepciones tras un cambio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/reapplyOverrides/README.md) | [Diseño](../../../design/use-cases/reapplyOverrides/README.md) | [Implementación](../../../implementation/use-cases/reapplyOverrides/README.md) | [Pruebas](../../../implementation/use-cases/reapplyOverrides/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Mantenimiento |
| Objetivo | Mantener los roles correctos cuando cambia lo que los decide. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-013 |
| Entidades del dominio | Extension, Override, Activity |

## Contexto

Moodle anuncia cambios de grupos, actividades actualizadas, cambios de fase de un taller y matriculaciones.

Cómo se hace: [Talleres](page:guides/teachers/workshop).

## Precondiciones

- Las actividades afectadas tienen excepciones.

## Postcondiciones

- Éxito: Los roles corresponden a la situación nueva.
- Fallo: Se vuelve a comprobar a los usuarios en su próxima visita o por la tarea.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Anuncia el cambio. | Encuentra las actividades afectadas. |
| 2 |  | Da y quita el rol a los usuarios afectados. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | La actividad se ha actualizado. | Repara además sus eventos de calendario. | Fin |
| A2 | 1 | Cambio de grupos y el plugin falla. | Lo anota sin detener el cambio. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |
| RN-012 | Un error del plugin nunca impide a un usuario abrir una actividad ni un cambio de grupos. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
