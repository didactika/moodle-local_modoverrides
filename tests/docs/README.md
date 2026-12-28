# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site and account) is in `_defaults.json`.

## Site

A local Moodle 4.5 to 5.2 with Activity overrides, the English and Spanish language packs and the theme Boost. Recipes point at `http://localhost:8405`; another one can be given when they run.

## Environment

`DOCS_PASSWORD`: password of the example accounts. `seed.php` sets it when it creates them.

## Example data

All names are invented. From the Moodle root, as the web server user:

```bash
DOCS_PASSWORD='<password>' php local/modoverrides/tests/docs/seed.php
```

From Moodle 5.1 the path starts with `public/`. The dates are set around the day the course is made, so run the script with `--remove` and again before taking the captures on a later day. `--remove` deletes the course, the accounts, the role and the external service.

| Account | Name | Role |
| --- | --- | --- |
| `moadmin` | Elvira Nogales | Manager and `mositeadmin` (`moodle/site:config`) |
| `moteacher` | Nuria Valbuena | Teacher in the course |
| `mostudent` | Marcos Ferrer | Student with an extension in the forum and the workshop |
| `mostudent2` | Irene Salas | Student whose extension starts later |
| `mostudent3` | Pablo Quintana | Student without overrides |
| `mostudent4` | Sara Montalbán | Student whose override has no effect |

The course `Modern Poetry` (`MO-POET`) has the forum `Reading journal`, past its cut-off date, the workshop `Poetry portfolio`, in the submission phase past its deadline, two groups and their overrides. The external service `Override sync` holds the four web service functions of the plugin.

## Capture

Run the recipes from the root of the repository with `DOCS_PASSWORD` set. `override-warning` saves an existing override without changing it, so the data does not have to be reset between runs.
