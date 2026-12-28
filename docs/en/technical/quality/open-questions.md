# Open questions

What the code, the change log and the history do not answer.

| ID | Question | Blocks | Asked | Answer |
| --- | --- | --- | --- | --- |
| Q-001 | How is the success of the plugin measured? | Goals of the vision | No |  |
| Q-002 | Who confirms the priority of the requirements? | Requirements catalogue | No |  |
| Q-003 | How many overrides must an activity support, and in how much time must a change be applied? | RNF-002 | No |  |
| Q-004 | Must the overrides removed with a group, an activity or a user be recorded in the logs? | UC-014 | No | Those removed with a group or a user are: each one triggers its deleted event. Those removed with an activity are not, as the deletion of the activity is already logged. |
