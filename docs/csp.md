# Content Security Policy compatibility

Use local styles and ES modules. Serve `.mjs` with a JavaScript media type. The
compatible profile is:

```http
Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; style-src-attr 'unsafe-inline'; img-src 'self' data:; object-src 'none'; base-uri 'none'; form-action 'self'
```

The `img-src` exception is for the pinned Accordion stylesheet's embedded SVG
chevron. The control's label and expanded state work with `img-src 'self'` if
that decoration may be omitted. Attribute forwarding rejects `data:` URLs,
inline handlers and executable document fields. `style` forwarding recognizes
only the declared geometry properties and validated lengths. The package's
controllers and component views do not evaluate props as JavaScript. Keep the
external-only script policy with either profile. Trusted application slots,
stylesheets and scripts remain the host application's responsibility.

## Strict style attributes

Replace `style-src-attr 'unsafe-inline'` with `style-src-attr 'none'` only for
pages that can accept the following contract restrictions. The CSS files and
Runtime are unchanged between profiles. `npm run test:csp` checks every pinned
HTML case under both actual HTTP headers on Chromium, Firefox and Playwright
WebKit. Fifteen components produced style-attribute violations in 29 cases.
The remaining pinned cases produced no CSP violations. This matrix also lists
conditional geometry that is source-reviewed outside those fixtures.

| Component | Affected geometry or state | Behavior under strict policy | Fallback and future change |
| --- | --- | --- | --- |
| AppShell, DocumentLayout | Initial shell metrics on the root | Browser rejects the SSR declarations. The controller measures the live layout and applies CSSOM values after initialization. The initial or no-JS sticky offsets can differ. | Use a normal document layout without offset-dependent sticky regions. Upstream could provide stylesheet defaults or classes for initial metrics. |
| CommandPalette | `max-height` in external results | Authored height cap is lost. Core selection and dismissal remain. | Omit the custom cap and use the default CSS. For custom values use a host-owned external class. An upstream class contract could make the supported presets portable. |
| DataTable | Initial widths, pin offsets and resize configuration | SSR widths and pin offsets can differ. CSSOM pin/resize updates are separate. Arrow resize works in both profiles, with a different starting width in the strict profile. | Use plain Table or omit custom widths, pinning and resizing. Upstream would need a stylesheet-based geometry contract for the same initial values. |
| Divider | Custom length such as `height: 2rem` | Custom size is lost. Divider semantics remain. | Use the standard horizontal/vertical variant. A host stylesheet may set a fixed size. An upstream class would be needed for a portable custom preset. |
| Drawer | Physical top offset and configured body padding | Custom positioning and padding are lost. Open and dismissal still use Runtime. | Use an unoffset canonical placement. Upstream classes could cover common offsets. |
| FormLayout | Label width in the horizontal layout | Custom column width is lost and the stylesheet default applies. | Use the default label width or stacked layout. External classes can set approved widths. |
| MenuBar, NavMenu | Item-depth styles, compact width or icon-size variables | Nesting and links remain in HTML, while indentation, compact geometry and icon sizing can differ. | Offer a flat list of labelled links or provide approved stylesheet classes. Upstream would need depth classes or selectors for the same indentation. |
| ProgressBar | Current fill width and custom height | The exposed progress value remains, but determinate visual fill and height can be wrong. | Use a native `<progress>` element and a text value for strict pages. Upstream would need a style-free value-to-fill contract for parity. |
| Skeleton, SkeletonGate | Reserved height and reveal duration | Placeholder height or transition duration can differ. Busy state and ready content remain. | Use a static placeholder with known stylesheet dimensions. Upstream classes could express reusable heights and durations. |
| Stepper | Item count and progress factor | Step labels and selection remain, while the visual progress track can differ. | Use an ordered list with the active step identified by text and `aria-current`. Upstream needs another contract for the visual track. |
| TableOfContents | Per-entry nesting level | Anchor targets remain reachable, while indentation can differ. | Use a native nested list of heading links. Upstream depth classes could support strict parity. |
| Tabs | Overflow container width supplied by the fixture | The explicit width is lost. Tab semantics and keyboard navigation remain. | Use an external layout instead of an inline width. For fixed host layouts this requires no upstream change. |
| Icon and forwarded geometry on any component | Non-default size variable or an allowed inline dimension provided by the host | Source-reviewed conditional case. The requested geometry is rejected. | Use standard icon sizing or host-owned stylesheet classes. Keep component size props and forwarded geometry distinct during migration. |

Select, DatePicker, Popover and Dropdown positioned their opened panels with
CSSOM in both profiles on all three engines. This does not extend strict
support to arbitrary application styles or unqualified controller variants.
