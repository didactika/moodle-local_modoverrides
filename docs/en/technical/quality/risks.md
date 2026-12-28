---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Risks

Exposure: high, medium or low. Architecture: yes when the risk can change the structure of the plugin.

| ID | Risk | Exposure | Architecture | Mitigation | Use cases |
| --- | --- | --- | --- | --- | --- |
| R-001 | A module stops using the capability to act outside its dates. | high | yes | Behat scenarios post and submit as a student. | participateOutsideDates |
| R-002 | Moodle changes how the forum renders its notices, which are hidden by their text. | medium | no | One script with the selectors (`amd/src/hide_notice.js`). | openOwnDates |
| R-003 | The override pages of assignment and lesson change, and the handlers that repeat their steps fall behind. | medium | no | Tests of each handler on the supported versions. | createOverrideBatch, updateOverrideBatch |
| R-004 | The two lines stop behaving the same. | medium | no | Both lines have the same tests. | openOwnDates |
| R-005 | Cron does not run. | medium | no | The user is checked on each visit and submission. | applyReachedDates, participateOutsideDates |
