---
id: UC-016
name: backupOverrides
title: Incluir las excepciones de una actividad en una copia
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Incluir las excepciones de una actividad en una copia — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/backupOverrides/README.md) | [Análisis](../../../analysis/use-cases/backupOverrides/README.md) | [Diseño](../../../design/use-cases/backupOverrides/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/backupOverrides/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/backupOverrides/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `backup_local_modoverrides_plugin` | copia | `backup/moodle2/backup_local_modoverrides_plugin.class.php:38` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Restauración con datos de usuarios | flujo principal | `tests/backup/backup_restore_test.php:120` | pasa |
| Restauración sin datos de usuarios | A1 | `tests/backup/backup_restore_test.php:138` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
