---
id: UC-017
name: restoreOverrides
title: Restaurar una actividad con sus excepciones
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Restaurar una actividad con sus excepciones — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreOverrides/README.md) | [Análisis](../../../analysis/use-cases/restoreOverrides/README.md) | [Diseño](../../../design/use-cases/restoreOverrides/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/restoreOverrides/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/restoreOverrides/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `process_local_modoverrides_override` | restauración | `backup/moodle2/restore_local_modoverrides_plugin.class.php:50` | sí |
| `process_local_modoverrides_date` | restauración | `backup/moodle2/restore_local_modoverrides_plugin.class.php:83` | sí |
| `after_restore_module` | restauración | `backup/moodle2/restore_local_modoverrides_plugin.class.php:99` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Restauración con datos de usuarios | flujo principal | `tests/backup/backup_restore_test.php:122` | pasa |
| Restauración sin datos de usuarios | A1 | `tests/backup/backup_restore_test.php:140` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
