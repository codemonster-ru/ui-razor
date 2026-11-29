# UI Razor 2.0.0-rc.1 release notes

UI Razor 2.0 provides the CodeMonster UI 2.x server-rendered catalog. It includes
60 canonically named components, a pinned set of CSS and token files, verified
icon geometry, and optional build-time bundles of the published Vanilla Runtime.
See the [component reference](components.md) for form semantics, styles, events
and platform adaptations.

For upgrades, explicitly configure private package view caches, publish assets
to a release-specific directory, and review the 37 released tags in the
[migration guide](migration.md). Select and DatePicker use the current
combobox markup. Every required editing flow needs an accessible server or
native fallback, along with server-side validation.

See the [compatibility policy](release.md), [CSP profiles](csp.md), and the
[manual accessibility checklist](accessibility.md) for release qualification.
