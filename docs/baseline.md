# Contract and repository baseline

The supported contract input is pinned in [cohort.json](../contracts/cohort.json).
It names the CodeMonster UI source revision, 60 component manifests, 178 HTML
cases, and the precise published package versions and integrity strings.
Vue is a reference implementation. Composer consumers do not install npm packages.

| Repository | Baseline |
| --- | --- |
| CodeMonster UI Razor | Clean `main` at `04cba3a3efea9c9392fe3171031e0b3804dd2749`. Published `v1.1.0` is `cc5cecd0c12bc1278deea477a5b3f1ec050ceb2b`. |
| CodeMonster UI | Clean `main` at `28e7f62efaf9b9e95b7b902203e4ce8f1411a283`. The approved published npm cohort points to `492a5d7eee84ebe1b4547f9c9882fd619a44c69e`. |
| Annabel | Remote `main` at `d9ec3789aed22b494eee63f14cde58e3d8070b0f`. The accepted CMS integration baseline is clean `codex/s1-authorization-hardening` at `b504705b00f9f0143a388613efd374f8dc72f23f`. S1–S6 and ANN-002 are recorded in the CMS documents on this branch. |
| Composer | Published Razor `2.1.0`, View `2.3.1`, Annabel Framework `1.17.1` and UI Razor `1.1.0`. |

[Historical data](../contracts/historical-baseline.json) retains the starting
DOM counts and the released 1.1.0 tag inventory. The historic PHP test suites
passed with the upstream fixtures contemporary to their own snapshots.
Compatibility with the current pinned cohort requires a separate run.
