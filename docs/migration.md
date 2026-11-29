# Migration from UI Razor 1.x

The baseline is the published `codemonster-ru/ui-razor` v1.1.0 catalog.
Razor Engine `2.1.0` implements `Codemonster\View\Contracts\SupportsInspectionInterface`.
That interface is available from View `2.1.0`. Install View `^2.1` before
migrating an application still locked to View `2.0`.
For the earliest Composer installs, change `codemonster-ru/ui` to
`codemonster-ru/ui-razor`. Register the same `cm` prefix with
`UiComponentProvider::withCache($privateUiCache)` or provide your trusted
EngineInterface. A zero-argument provider used a system temp directory in
1.x. The 2.0 API requires a private executable cache managed by the application.

Use a fresh immutable public directory for the 2.0 CSS, tokens and optional JS.
Update stylesheet URLs together. Verify class and token overrides against the
current cohort. An existing directory with different content is rejected.
Rollback restores the matching release, private cache generation and asset
directory. Recheck all attribute destinations before enabling the new UI.
Forwarded values use the 2.0 URL scheme, typed boolean, ARIA, ID and style
policies. Bind booleans through bare props or PHP expressions.
Use explicit server validation and fallback for enhanced forms.

## Released tag inventory

All rows retain the same tag. The entries name the consumer-facing changes
to review beyond the global styles, attributes, and cache migration.

| v1.1.0 tag | Review when moving to 2.0 |
| --- | --- |
| `cm-accordion` | Keep id, items, open-items and item-specific slots. Existing initial open/disabled rules remain. Load `accordion` if closed panels must be opened in the browser. |
| `cm-alert` | Keep title, tone and title/icon/default content. Review the status or alert role and announce the message only as its urgency requires. |
| `cm-avatar` | Keep image, alt, label and size/shape. Image URLs use the shared resource policy. |
| `cm-badge` | Keep tones, including the legacy warning/warn mapping. Use `variant="outline"` for the stable 2.0 outline class. |
| `cm-breadcrumbs` | Keep items, accessible label and separator slot. Review link URLs and current-item flags. |
| `cm-button` | Keep type default `button`, semantic anchors and leading/trailing slots. More tones and block are available. Loading changes its spinner markup and prevents activation. |
| `cm-card` | Keep element, title, compact and header/default/footer regions. Update styles based on the card anatomy. |
| `cm-checkbox` | Keep native name, value, checked, required and disabled. Mixed state needs `checkbox`; non-mixed submission remains native. |
| `cm-command-palette` | Keep command records and static slots. Explicit open/query take precedence over default props. Review external-results, auto-activate, dismissal and host-owned queries. |
| `cm-container` | Keep semantic element, width and fluid. Verify new cohort width and token overrides. |
| `cm-data-table` | Keep scalar id/cells data, optional server page counts, selection and sorting. Page size now uses enhanced Select. Review new column widths, pinning, expansion and events; application still owns data and mutations. |
| `cm-date-picker` | A 1.x native date input becomes a labelled combobox and hidden value. Provide id, and explicitly migrate native validation and fallbacks. ISO modes, reset and controller events are described in the component and forms guides. |
| `cm-dialog` | Retain id/header/body/description/actions/footer and dismissal lock. Use the published dialog events for open requests and supply an accessible name. |
| `cm-divider` | Keep orientation. Supply dimensions through supported lengths or a trusted stylesheet. |
| `cm-drawer` | Retain start/end, add physical edges as applicable. Supply a name, verify body padding and dismissal, and exercise focus behavior. |
| `cm-dropdown` | Keep items, placement and trigger. Use default-open and close-on-select as needed; an authored default slot is the portable custom menu surface. |
| `cm-field` | Keep explicit control-id and label/default/description/error slots. Validation error precedes the help region in DOM. Add floating styles only when the native control supplies appropriate placeholder semantics. |
| `cm-fieldset` | Keep native fieldset/legend and region slots. Verify description/error ID relationships at the new theme. |
| `cm-grid` | Keep semantic element and content. Responsive layout belongs to CSS and application classes. |
| `cm-icon-button` | Keep required label, size, type and icon content. 2.0 supports the full Button emphasis palette. |
| `cm-inline` | Keep semantic element and wrap. Preserve DOM order when styling with the new cohort. |
| `cm-input` | Keep native value/name and constraints. Number type is available. Enable `input` for clear/reveal and label both optional controls. |
| `cm-link` | Keep href, tone and underline. URI policy is enforced and new browsing contexts receive safe rel tokens. |
| `cm-menu` | Keep structured item records, accessible label and item-specific slots. Preserve genuine hrefs and use the documented runtime events. |
| `cm-popover` | Keep trigger/content slots. Relationships use the 2.0 dialog-style popover, with explicit dismissal/focus policy. |
| `cm-progress-bar` | Keep label and progress semantics. Use bounded height, striped/animated classes and verify reduced-motion. |
| `cm-progress-spinner` | Keep required accessible label, tone and size. Prefer a typed stroke width over forwarded attributes. |
| `cm-radio` | Keep native radio grouping, name, value, checked and form behavior. |
| `cm-select` | The native 1.x select becomes an enhanced 2.0 combobox. Provide an id and a named valid value. Keep a native select or separate server form where the browser must enforce required selection. |
| `cm-section` | Keep semantic element and surface. Recheck content landmarks and theme tokens. |
| `cm-skeleton` | Keep decorative and animated behavior. Height uses a validated CSS length. |
| `cm-stack` | Keep semantic element and slot. Preserve reading order when applying custom CSS. |
| `cm-switch` | Keep native checkbox submission and thumb slot. Load `switch` for explicit aria-checked synchronization. |
| `cm-table` | Keep caption/header/body/footer and the native semantic table. Review named keyboard scroll region and sticky behavior in the application. |
| `cm-tabs` | Keep items and initial selection. Custom tab/panel IDs and optional scroll controls follow the upstream controller. Static named slots contain trusted content. |
| `cm-textarea` | Keep native form properties, value and multiline content. Associate label and errors with the control rather than a wrapper. |
| `cm-tooltip` | Keep the generated button path and content. A custom default trigger authors its own classes and aria-describedby. Set delay and portaling only where needed. |

The development-only `cm-tag` was outside the published 1.1.0 catalog.
Use Badge for status text and tones. Convert Vue router and icon geometry
objects into validated URLs and published icon names in PHP before rendering.
