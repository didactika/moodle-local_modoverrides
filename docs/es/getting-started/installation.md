---
title: Instalación
summary: Requisitos, y cómo instalar, actualizar y desinstalar el plugin.
order: 10
---

Esta página es para administradores del sitio.

## Requisitos

- Moodle 4.5 a 5.2, con la versión de PHP que exija su versión de Moodle.
- Moodle 5.3 tiene una línea propia. Consulte [Compatibilidad](page:reference/compatibility).
- El cron cada minuto: las prórrogas que empiezan o terminan mientras nadie abre la actividad, y la reparación de los eventos del calendario, se ejecutan desde las tareas programadas. Consulte [Cron](https://docs.moodle.org/es/Cron) en la documentación de Moodle.

## Instalar desde una versión publicada

1. Descargue el ZIP `-m405` más reciente de las [versiones publicadas](https://github.com/didactika/moodle-local_modoverrides/releases).
2. Vaya a **Administración del sitio > Extensiones > Instalar extensiones** y pulse **Seleccione un archivo...** (1) para elegir el ZIP.
3. Pulse **Instalar extensión desde el archivo ZIP** (2) y siga las indicaciones.

![El instalador de extensiones con el botón para elegir un archivo (1) y el botón para instalar desde el ZIP (2)](asset:es/install-zip.png)

## Instalar con Git

Ejecute estas órdenes desde la raíz de Moodle:

```bash
# Moodle 4.5 y 5.0
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-local_modoverrides.git local/modoverrides

# Moodle 5.1 y 5.2
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-local_modoverrides.git public/local/modoverrides

php admin/cli/upgrade.php
```

La instalación crea el rol **Fechas de la actividad ampliadas**, que solo asigna el plugin (consulte [Cómo funciona](page:concepts/how-it-works)). El plugin no tiene ajustes.

## Actualizar

Instale el ZIP nuevo de la misma forma, o ejecute `git pull` en la carpeta del plugin y después `php admin/cli/upgrade.php`.

## Desinstalar

La desinstalación elimina todas las excepciones del plugin, los eventos del calendario que creó, sus asignaciones de rol y el rol **Fechas de la actividad ampliadas**. Las excepciones de cuestionarios, tareas y lecciones son de Moodle y se conservan.

1. Vaya a **Administración del sitio > Extensiones > Vista general de extensiones**.
2. Busque **Excepciones de actividad** y pulse **Desinstalar** (1). Moodle le pedirá confirmación.

![La fila de Excepciones de actividad en la vista general de extensiones con el enlace Desinstalar marcado como 1](asset:es/uninstall.png)

## Siguiente paso

Siga el [inicio rápido](page:getting-started/quick-start).
