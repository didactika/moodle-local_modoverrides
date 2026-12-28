---
id: UC-004
name: duplicateOverride
title: Copiar una excepción a otro
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Copiar una excepción a otro — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/duplicateOverride/README.md) | **Análisis** | [Diseño](../../../design/use-cases/duplicateOverride/README.md) | [Implementación](../../../implementation/use-cases/duplicateOverride/README.md) | [Pruebas](../../../implementation/use-cases/duplicateOverride/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/duplicateOverride/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DuplicateOverrideView | frontera | La página que usa el actor. |
| OverrideController | control | Valida y guarda la excepción, y la aplica como `createOverride`. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El formulario lanza `usersnone` o `groupsnone`. |
| A2 | `validate_data` devuelve los errores. |
| A3 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
