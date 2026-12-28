---
id: UC-007
name: participateOutsideDates
title: Post or submit outside the activity dates
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Post or submit outside the activity dates — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/participateOutsideDates/README.md) | **Analysis** | [Design](../../../design/use-cases/participateOutsideDates/README.md) | [Implementation](../../../implementation/use-cases/participateOutsideDates/README.md) | [Tests](../../../implementation/use-cases/participateOutsideDates/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/participateOutsideDates/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ParticipateOutsideDatesView | boundary | The page the actor uses. |
| ActivityController | control | Finds the activity of the request and its dates. |
| ExtensionController | control | Gives or removes the role. |
| DateWindowController | control | Resolves the dates of the user. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| Override | entity | The dates of a user or a group in an activity. |
| Extension | entity | The role that lets a user act outside the activity dates. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `grantOrRevoke` revokes. |
| A2 | `applies` is false (RN-006). |
| A3 | `is_extended` is false. |
| A4 | `ActivityController` finds the activity. |
| A5 | The error is caught (RN-012). |

## Collaboration

![Collaboration](./collaboration.svg)
