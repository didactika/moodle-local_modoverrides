---
id: UC-016
name: backupOverrides
title: Incluir las excepciones de una actividad en una copia
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Incluir las excepciones de una actividad en una copia — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/backupOverrides/README.md) | **Análisis** | [Diseño](../../../design/use-cases/backupOverrides/README.md) | [Implementación](../../../implementation/use-cases/backupOverrides/README.md) | [Pruebas](../../../implementation/use-cases/backupOverrides/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/backupOverrides/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| BackupApi | frontera | La API que usa el actor. |
| OverrideController | control | Entrega las excepciones a la copia. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La consulta deja las de grupo. |
| A2 | La estructura queda vacía. |

## Colaboración

![Colaboración](./collaboration.svg)
