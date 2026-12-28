---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento de configuración | Valor |
| --- | --- |
| Lenguaje | PHP 8.1 o posterior, JavaScript, CSS |
| Framework | Moodle 4.5 a 5.2 (`version.php:30`) |
| Persistencia | Base de datos de Moodle, tablas en `db/install.xml` |
| Pruebas | PHPUnit, Behat |
| Construcción y ejecución | Scripts: la construcción de JavaScript de Moodle |
| Integración continua | `.github/workflows/ci.yml` |

## Ajustes del sitio

Ninguno. Las dos tareas programadas están en `db/tasks.php`; véase [Ajustes y tareas](page:reference/settings).

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
