---
id: UC-017
name: restoreOverrides
title: Restaurar una actividad con sus excepciones
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Restaurar una actividad con sus excepciones — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreOverrides/README.md) | [Análisis](../../../analysis/use-cases/restoreOverrides/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/restoreOverrides/README.md) | [Pruebas](../../../implementation/use-cases/restoreOverrides/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/restoreOverrides/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `process_local_modoverrides_override` | restauración | `backup/moodle2/restore_local_modoverrides_plugin.class.php:50` |
| `process_local_modoverrides_date` | restauración | `backup/moodle2/restore_local_modoverrides_plugin.class.php:83` |
| `after_restore_module` | restauración | `backup/moodle2/restore_local_modoverrides_plugin.class.php:99` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `restore_local_modoverrides_plugin` | datos de la copia | excepciones creadas | las sin correspondencia se omiten |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | creación |
| `role_assignments`, `event` | creación |
