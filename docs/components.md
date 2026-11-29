# Component reference

Generated from the pinned CodeMonster UI component manifests. This guide shows the portable contract and the Razor adaptations. The referenced case inputs are runnable in the PHP gallery. See [installation and bootstrap](../README.md) and [platform adaptations](platform.md).

Event names in this reference describe the manifest semantics. Razor hosts receive the browser events from the published Vanilla controllers, as shown by the [platform runtime contract](platform.md#vanilla-runtime) and the upstream behavior scenarios.

## Accordion

A list of labelled disclosure regions with shared single or multiple expansion behavior.

Tag `<cm-accordion>`. Runtime `accordion`.

**Without JavaScript.** Initially open panels can be read. Essential additional sections need links or a native disclosure.

**Accessibility.** Use labelled headings, unique triggers and panels, and expanded state.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/accordion) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/accordion/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=accordion%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-accordion :id="$example['id']" :items="$example['items']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | Stable DOM id prefix for trigger and panel relationships. |
| `items` | collection | Yes | — | — | Ordered serializable disclosure items. |
| `open-items` | nullable | No | `null` | — | Controlled ordered list of open item ids. |
| `default-open-items` | collection | No | `[]` | — | Initial open item ids when openItems is omitted. |
| `multiple` | boolean | No | `false` | — | Allows more than one enabled panel to remain open. |

**Slots**

- `trigger{ItemId}` — Trusted trigger content for one item, where a kebab-case item id becomes UpperCamelCase.
- `panel{ItemId}` — Trusted panel content for one item, where a kebab-case item id becomes UpperCamelCase.

**Events**

- `openChange` — Reports the next ordered open item ids after user activation.

**States.** `default`, `open`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## AdminLayout

An application shell with a collapsible sidebar, a header, and a mobile drawer. State lives in attributes on the root rather than a slot scope, so both adapters render it and one controller flips it.

Tag `<cm-admin-layout>`. Runtime `admin-layout`.

**Without JavaScript.** The shell and default navigation remain visible. Provide an independent route to essential mobile navigation.

**Accessibility.** Test drawer focus, Escape and inert background at narrow widths.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/admin-layout) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/admin-layout/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=admin-layout%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-admin-layout :id="$example['id']">
  <!-- Authored content -->
  <razor-slot name="brand"><!-- Authored content --></razor-slot>
  <razor-slot name="aside"><!-- Authored content --></razor-slot>
  <razor-slot name="header"><!-- Authored content --></razor-slot>
</cm-admin-layout>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | Names the sidebar; the mobile toggle points at it with aria-controls. |
| `sidebar-collapsed` | boolean | No | `false` | — | — |
| `mobile-sidebar-open` | boolean | No | `false` | — | — |
| `mobile-sidebar-open-label` | string | No | `"Open navigation"` | — | — |
| `mobile-sidebar-close-label` | string | No | `"Close navigation"` | — | — |

**Slots**

- `default` (required) — Page content, rendered inside the main landmark.
- `brand` — Product identity at the top of the sidebar.
- `aside` — Sidebar content, usually navigation.
- `header` — Header content beside the mobile toggle.
- `mobileBrand` — Product identity shown in the header on narrow screens.
- `mobileToggle` — Replaces the default drawer button.
- `footer` — Content below the main landmark.

**Events**

- `sidebarCollapsedChange` — Reports the desktop sidebar state.
- `mobileSidebarOpenChange` — Reports the mobile drawer state.

**States.** `default`, `collapsed`, `mobile-open`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## AdminShell

A fixed administrative frame: a topbar above a sidebar and workspace. It holds no state, so it is regions and nothing else.

Tag `<cm-admin-shell>`. Runtime `shell-metrics`.

**Without JavaScript.** The native frame and links remain usable.

**Accessibility.** Provide a named navigation landmark and keep sticky regions clear of focused content.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/admin-shell) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/admin-shell/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=admin-shell%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-admin-shell>
  <!-- Authored content -->
  <razor-slot name="brand"><!-- Authored content --></razor-slot>
  <razor-slot name="sidebar"><!-- Authored content --></razor-slot>
</cm-admin-shell>
```

**Slots**

- `default` (required) — Workspace content, rendered inside the main landmark.
- `brand` — Product identity at the start of the topbar.
- `header` — Topbar content beside the brand.
- `headerActions` — Controls at the end of the topbar.
- `sidebar` — Navigation beside the workspace.
- `footer` — Content below the workspace.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Alert

A text-first status or contextual message.

Tag `<cm-alert>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/alert) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/alert/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=alert%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-alert :title="$example['title']">
  <!-- Authored content -->
</cm-alert>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `tone` | enum | No | `"info"` | `"neutral"`, `"primary"`, `"success"`, `"info"`, `"warning"`, `"help"`, `"danger"`, `"contrast"` | — |
| `title` | nullable-string | No | `null` | — | — |

**Slots**

- `default` (required) — Alert body content.
- `title` — Trusted title content overriding the title prop.
- `icon` — Decorative trusted leading content.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## AppShell

An application frame of header, subheader, sidebar, content, aside and footer. Sticky offsets are published as custom properties that read from declared heights, so the layout is correct before any script runs; a controller narrows them to the observed heights afterwards. The sidebar's collapsed state is an attribute on the root, and its control is marked rather than wired.

Tag `<cm-app-shell>`. Runtime `app-shell shell-metrics`.

**Without JavaScript.** The authored layout and default sidebar state remain available.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Use an authored data-cm-sidebar-toggle button and the contentSubheader slot. Template refs and reactive Vue slot scope are adapter-specific.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/app-shell) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/app-shell/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=app-shell%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-app-shell :layout="$example['layout']">
  <razor-slot name="header"><!-- Authored content --></razor-slot>
  <razor-slot name="subheader"><!-- Authored content --></razor-slot>
  <razor-slot name="sidebar"><!-- Authored content --></razor-slot>
  <!-- Authored content -->
  <razor-slot name="aside"><!-- Authored content --></razor-slot>
  <razor-slot name="footer"><!-- Authored content --></razor-slot>
</cm-app-shell>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `layout` | enum | No | `"sidebar-content-aside"` | `"content"`, `"sidebar-content"`, `"sidebar-content-aside"` | — |
| `sidebar-collapsed` | boolean | No | `false` | — | — |
| `sticky-header` | boolean | No | `false` | — | — |

**Slots**

- `default` (required) — Main content.
- `header` — Application header.
- `subheader` — Secondary bar below the header.
- `sidebar` — Primary navigation.
- `aside` — Contextual panel.
- `footer` — Application footer.

**Events**

- `sidebarCollapsedChange` — Reports the new collapsed state.

**States.** `collapsed`, `sticky`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## AsideArea

A complementary region with a padded interior.

Tag `<cm-aside-area>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/aside-area) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/aside-area/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=aside-area%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-aside-area>
  <!-- Authored content -->
</cm-aside-area>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"aside"` | — | — |
| `appearance` | enum | No | `"default"` | `"default"`, `"plain"` | — |

**Slots**

- `default` (required)

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## AuthLayout

A centered sign-in page with optional branding and account links.

Tag `<cm-auth-layout>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/auth-layout) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/auth-layout/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=auth-layout%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-auth-layout :title="$example['title']" :description="$example['description']">
  <razor-slot name="brand"><!-- Authored content --></razor-slot>
  <!-- Authored content -->
  <razor-slot name="footer"><!-- Authored content --></razor-slot>
</cm-auth-layout>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"main"` | — | — |
| `title` | nullable-string | No | `null` | — | — |
| `description` | nullable-string | No | `null` | — | — |
| `fill-viewport` | boolean | No | `true` | — | — |
| `centered` | boolean | No | `true` | — | — |
| `surface` | boolean | No | `true` | — | — |

**Slots**

- `brand`
- `title`
- `description`
- `default`
- `footer`

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Avatar

A compact image or text identity fallback.

Tag `<cm-avatar>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/avatar) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/avatar/cases/image.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=avatar%2Fimage)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-avatar :image="$example['image']" :image-alt="$example['imageAlt']" :size="$example['size']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `image` | nullable-string | No | `null` | — | — |
| `image-alt` | string | No | `""` | — | — |
| `label` | nullable-string | No | `null` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `shape` | enum | No | `"square"` | `"square"`, `"circle"` | — |

**Slots**

- `default` — Trusted fallback content after image and label.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Badge

A compact inline label for status or categorization, with filled and outlined variants.

Tag `<cm-badge>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/badge) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/badge/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=badge%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-badge>
  <!-- Authored content -->
</cm-badge>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `tone` | enum | No | `"neutral"` | `"neutral"`, `"primary"`, `"success"`, `"info"`, `"warning"`, `"warn"`, `"help"`, `"danger"`, `"contrast"` | — |
| `variant` | enum | No | `"filled"` | `"filled"`, `"outline"` | — |

**Slots**

- `default` (required) — Visible badge text or trusted inline content.

**States.** `default`, `outline`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Breadcrumbs

An accessible ordered hierarchy ending at the current page.

Tag `<cm-breadcrumbs>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/breadcrumbs) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/breadcrumbs/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=breadcrumbs%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-breadcrumbs :items="$example['items']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `items` | collection | Yes | — | — | — |
| `aria-label` | string | No | `"Breadcrumb"` | — | — |

**Slots**

- `separator` — Trusted visual separator reused between items.

**States.** `default`, `disabled`, `current`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Button

A native button or explicit link action with shared variants, sizes, content regions, and busy semantics.

Tag `<cm-button>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/button) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/button/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=button%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-button>
  <!-- Authored content -->
</cm-button>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `variant` | enum | No | `"primary"` | `"primary"`, `"secondary"`, `"success"`, `"info"`, `"warn"`, `"help"`, `"danger"`, `"contrast"`, `"ghost"` | Visual action emphasis. |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | Shared control height and spacing scale. |
| `type` | enum | No | `"button"` | `"button"`, `"submit"`, `"reset"` | Native button type in button mode; ignored in link mode. |
| `href` | nullable | No | `null` | — | A non-empty link destination switches the semantic root to an anchor. |
| `block` | boolean | No | `false` | — | Fills the available inline width. |
| `disabled` | boolean | No | `false` | — | Prevents activation using native or link-mode disabled semantics. |
| `loading` | boolean | No | `false` | — | Exposes busy state, prevents activation, and renders a progress indicator. |

**Slots**

- `default` (required) — Accessible action label and primary content.
- `leading` — Decorative or labelled content before the action label.
- `trailing` — Decorative or labelled content after the action label.

**Events**

- `click` — Native click activation from the enabled semantic root.

**States.** `default`, `disabled`, `loading`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Card

A structural surface with optional header, body, and footer regions.

Tag `<cm-card>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/card) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/card/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=card%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-card>
  <!-- Authored content -->
</cm-card>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `element` | enum | No | `"section"` | `"section"`, `"article"`, `"div"` | Finite semantic root selection for the grouped content. |
| `title` | nullable | No | `null` | — | Fallback header text used only when the header slot is absent. |
| `compact` | boolean | No | `false` | — | Uses the compact shared surface spacing. |

**Slots**

- `header` — Header content that takes precedence over the fallback title.
- `default` — Primary card body content.
- `footer` — Actions or supporting content after the body.

**States.** `default`, `compact`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Checkbox

A labeled native checkbox with shared sizing and validation presentation.

Tag `<cm-checkbox>`. Runtime `checkbox when indeterminate`.

**Without JavaScript.** Native checked/unchecked state and submit work. Mixed state needs the controller.

**Accessibility.** Associate a label with the native checkbox.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/checkbox) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/checkbox/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=checkbox%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-checkbox :label="$example['label']" :name="$example['name']" :value="$example['value']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `checked` | boolean | No | `false` | — | — |
| `value` | string | No | `"on"` | — | — |
| `label` | string | No | `""` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `invalid` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `required` | boolean | No | `false` | — | — |
| `indeterminate` | boolean | No | `false` | — | — |

**Slots**

- `default` — Visible trusted label content.

**Events**

- `change` — Native change event carrying the current checked state.

**States.** `default`, `checked`, `indeterminate`, `disabled`, `invalid`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## ColumnChooser

A popover of native checkboxes that chooses which DataTable columns are shown. Popover controls disclosure and ColumnChooser derives the selected keys and aggregate checkbox.

Tag `<cm-column-chooser>`. Runtime `popover column-chooser`.

**Without JavaScript.** Use a server form to choose columns when this action is required.

**Accessibility.** Keep the chooser trigger named, expose required options and verify mixed state.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/column-chooser) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/column-chooser/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=column-chooser%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-column-chooser :id="$example['id']" :columns="$example['columns']" :required-column-keys="$example['requiredColumnKeys']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | Names the trigger; the panel derives its own identifier from it. |
| `columns` | collection | Yes | — | — | — |
| `visible-column-keys` | nullable | No | `null` | — | Shown columns. Null shows every column, which is where an uncontrolled chooser starts. |
| `required-column-keys` | collection | No | — | — | Columns that are always shown and cannot be cleared. |
| `disabled` | boolean | No | `false` | — | — |
| `trigger-label` | string | No | `"Configure columns"` | — | — |
| `all-label` | string | No | `"All columns"` | — | — |

**Slots**

- `trigger` — Trusted content replacing the default trigger label.

**Events**

- `visibleColumnsChange` — Reports the shown column keys in declaration order.

**States.** `default`, `open`, `disabled`, `mixed`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## CommandPalette

A modal searchable list of application commands.

Tag `<cm-command-palette>`. Runtime `command-palette`.

**Without JavaScript.** Provide a plain list of actions or a server search page.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Use command-specific named slots or scalar options. The application supplies external results; Vue callbacks and scoped result renderers are platform-specific.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/command-palette) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/command-palette/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=command-palette%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-command-palette :id="$example['id']" :title="$example['title']" :commands="$example['commands']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | — |
| `title` | string | Yes | — | — | — |
| `commands` | collection | Yes | — | — | — |
| `open` | boolean | No | `false` | — | — |
| `default-open` | boolean | No | `false` | — | — |
| `query` | string | No | `""` | — | — |
| `default-query` | string | No | `""` | — | — |
| `loading` | boolean | No | `false` | — | — |
| `placeholder` | string | No | `"Search commands"` | — | — |
| `loading-text` | string | No | `"Loading commands…"` | — | — |
| `idle-text` | string | No | `"Start typing to search."` | — | — |
| `empty-text` | string | No | `"No commands found."` | — | — |
| `close-label` | string | No | `"Close"` | — | — |
| `filter` | boolean | No | `true` | — | — |
| `auto-activate` | boolean | No | `true` | — | — |
| `close-on-select` | boolean | No | `true` | — | — |
| `close-on-overlay-click` | boolean | No | `false` | — | — |
| `close-on-escape` | boolean | No | `true` | — | — |
| `dividers` | boolean | No | `true` | — | — |
| `max-height` | nullable-css-length | No | — | — | — |

**Slots**

- `actions` — Trusted header actions beside the title.
- `command{UpperCamelId}` — Trusted per-command content inside the component-owned option.
- `item` (Vue only) — Vue fallback renderer for each command.
- `results` (Vue only) — Vue scoped replacement for the results area.
- `loading` — Trusted loading status content.
- `idle` — Trusted idle status content.
- `empty` — Trusted no-results content.
- `footer` — Trusted footer content after results.

**Events**

- `openChange` — Reports the next modal state.
- `queryChange` — Reports the current plain-text query.
- `select` — Reports the selected enabled command id.
- `submit` — Reports the current query when no command is active.

**States.** `closed`, `open`, `loading`, `idle`, `filtered`, `empty`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Container

A centered responsive inline-size constraint with stable gutters.

Tag `<cm-container>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/container) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/container/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=container%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-container>
  <!-- Authored content -->
</cm-container>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `element` | enum | No | `"div"` | `"div"`, `"main"`, `"section"` | — |
| `size` | nullable | No | `null` | — | — |
| `fluid` | boolean | No | `false` | — | — |

**Slots**

- `default` (required) — Trusted container content.

**States.** `default`, `md`, `lg`, `xl`, `2xl`, `fluid`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## ContentArea

A main landmark with optional inset spacing.

Tag `<cm-content-area>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/content-area) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/content-area/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=content-area%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-content-area>
  <!-- Authored content -->
</cm-content-area>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"main"` | — | — |
| `padded` | boolean | No | `true` | — | — |

**Slots**

- `default` (required)

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## DataTable

A server-friendly tabular data view with sorting, row selection, and pagination requests.

Tag `<cm-data-table>`. Runtime `data-table select`.

**Without JavaScript.** The server-rendered table is readable. Use links or forms for server sorting, paging and column preferences.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Use escaped scalar records, explicit row-key paths or id/cells records. expandedRow is a trusted static slot. An authored Table provides per-row rich semantics. A positive page size and existing row/column identities are required.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/data-table) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/data-table/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=data-table%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-data-table :id="$example['id']" :caption="$example['caption']" :columns="$example['columns']" :rows="$example['rows']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | — |
| `columns` | collection | Yes | — | — | — |
| `rows` | collection | No | `[]` | — | — |
| `row-key` | string | No | — | — | A path into host records. Vue also accepts a resolver function. |
| `caption` | string | No | `""` | — | — |
| `density` | enum | No | `"default"` | `"default"`, `"compact"` | — |
| `striped` | boolean | No | `false` | — | — |
| `column-dividers` | boolean | No | `false` | — | — |
| `sticky-header` | boolean | No | `false` | — | — |
| `resizable-columns` | boolean | No | `false` | — | — |
| `column-widths` | structured | No | — | — | — |
| `default-column-widths` | structured | No | — | — | — |
| `resize-column-label-template` | string | No | `"Resize {column} column"` | — | — |
| `visible-column-keys` | nullable | No | `null` | — | — |
| `selectable` | boolean | No | `false` | — | — |
| `selected-row-ids` | collection | No | `[]` | — | — |
| `sort` | nullable | No | `null` | — | — |
| `page` | number | No | `1` | — | — |
| `page-count` | number | No | `1` | — | — |
| `page-size` | number | No | `10` | — | — |
| `page-size-options` | collection | No | `[]` | — | — |
| `total-rows` | nullable-number | No | `null` | — | — |
| `loading` | boolean | No | `false` | — | — |
| `error` | boolean | No | `false` | — | — |
| `empty-text` | string | No | `"No data"` | — | — |
| `loading-text` | string | No | `"Loading..."` | — | — |
| `error-text` | string | No | `"Failed to load data"` | — | — |
| `pagination-label` | string | No | `"Table pagination"` | — | — |
| `rows-per-page-label` | string | No | `"Rows per page"` | — | — |
| `page-summary-template` | string | No | `"Page {page} of {pageCount}"` | — | — |
| `pagination-summary-template` | string | No | `"{firstRow}-{lastRow} of {totalRows}"` | — | — |
| `empty-pagination-summary-text` | string | No | `"0 rows"` | — | — |
| `previous-page-text` | string | No | `"Previous"` | — | — |
| `next-page-text` | string | No | `"Next"` | — | — |
| `previous-page-label` | string | No | `"Previous page"` | — | — |
| `next-page-label` | string | No | `"Next page"` | — | — |
| `select-all-label` | string | No | `"Select all rows"` | — | — |
| `select-row-label-template` | string | No | `"Select {row}"` | — | — |
| `sort-ascending-label-template` | string | No | `"Sort {column} ascending"` | — | — |
| `sort-descending-label-template` | string | No | `"Sort {column} descending"` | — | — |
| `clear-sort-label-template` | string | No | `"Clear sorting for {column}"` | — | — |

**Slots**

- `expandedRow` — Details for an expanded data row.
- `pagination` — Vue pagination contents with the page, page count and size, size options, total, and rendered row count.

**Events**

- `expansionChange` — Vanilla reports the row ID and its new expanded state.
- `columnResizeEnd` — Reports the final current CSS widths by column key.
- `sortChange` — Reports the next single-column sort state or null.
- `selectionChange` — Reports selected row ids in rendered row order.
- `pageChange` — Reports the requested one-based page.
- `pageSizeChange` — Reports the requested positive page size.

**States.** `default`, `sorted`, `selected`, `paginated`, `empty`, `loading`, `error`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## DatePicker

A labelled calendar for single, multiple, or range selection of ISO dates, months, and years.

Tag `<cm-date-picker>`. Runtime `date-picker`.

**Without JavaScript.** The initial values are readable and submitted; offer an independent native form or server route for editing.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Provide id explicitly. ISO scalar values are used for single/month/year/time and list values for multiple/range. App validates required values on the server. Localized rendering outside en-US uses ext-intl.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/date-picker) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/date-picker/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=date-picker%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-date-picker :min="$example['min']" :max="$example['max']" :required="$example['required']" :id="$example['id']" :name="$example['name']" :aria-label="$example['aria-label']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `value` | structured | No | `""` | — | — |
| `min` | nullable | No | `null` | — | — |
| `max` | nullable | No | `null` | — | — |
| `multiple` | boolean | No | `false` | — | — |
| `range` | boolean | No | `false` | — | — |
| `month-picker` | boolean | No | `false` | — | — |
| `year-picker` | boolean | No | `false` | — | — |
| `show-time` | boolean | No | `false` | — | — |
| `minute-step` | number | No | `1` | — | — |
| `placement` | enum | No | `"bottom-start"` | `"bottom-start"`, `"bottom-end"` | — |
| `teleport-to` | string | No | — | — | — |
| `disable-teleport` | boolean | No | `false` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `invalid` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `readonly` | boolean | No | `false` | — | — |
| `required` | boolean | No | `false` | — | — |
| `clearable` | boolean | No | `false` | — | — |
| `clear-label` | string | No | `"Clear date"` | — | — |

**Events**

- `valueChange` — Reports the ISO selection as a single value or, in Vue array modes, a list of values.
- `selectionChange` — In Vanilla array modes, reports multiple or range and the selected ISO values.

**States.** `default`, `value`, `clearable`, `invalid`, `disabled`, `readonly`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Dialog

A native modal dialog with deterministic focus management.

Tag `<cm-dialog>`. Runtime `dialog`.

**Without JavaScript.** Provide a normal confirmation page or inline form for essential actions.

**Accessibility.** Name the dialog and preserve initial focus, modal focus containment, Escape policy and restoration.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/dialog) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/dialog/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=dialog%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-dialog :id="$example['id']" :title="$example['title']" :description="$example['description']">
  <!-- Authored content -->
  <razor-slot name="footer"><!-- Authored content --></razor-slot>
</cm-dialog>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | — |
| `title` | string | No | — | — | — |
| `aria-label` | string | No | — | — | — |
| `aria-labelledby` | string | No | — | — | — |
| `aria-describedby` | string | No | — | — | — |
| `description` | nullable | No | `null` | — | — |
| `open` | boolean | No | `false` | — | — |
| `default-open` | boolean | No | `false` | — | — |
| `close-label` | string | No | `"Close"` | — | — |
| `dismissible` | boolean | No | `true` | — | — |
| `close-on-escape` | boolean | No | `true` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `dividers` | boolean | No | `false` | — | — |

**Slots**

- `default`
- `header`
- `description`
- `actions`
- `footer`

**Events**

- `openChange` — Reports the next modal state.

**States.** `closed`, `open`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Divider

A native separator with horizontal or vertical orientation.

Tag `<cm-divider>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/divider) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/divider/cases/horizontal.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=divider%2Fhorizontal)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-divider />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `orientation` | enum | No | `"horizontal"` | `"horizontal"`, `"vertical"` | — |

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## DocumentLayout

A reading frame of header, subheader, chapter sidebar, body, contextual aside and footer. Sticky offsets are published as custom properties that read from declared heights, so the layout is correct before any script runs; a controller narrows them to the observed heights afterwards.

Tag `<cm-document-layout>`. Runtime `shell-metrics`.

**Without JavaScript.** Document content, landmarks and links remain accessible.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/document-layout) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/document-layout/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=document-layout%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-document-layout :layout="$example['layout']">
  <razor-slot name="header"><!-- Authored content --></razor-slot>
  <razor-slot name="subheader"><!-- Authored content --></razor-slot>
  <razor-slot name="sidebar"><!-- Authored content --></razor-slot>
  <!-- Authored content -->
  <razor-slot name="aside"><!-- Authored content --></razor-slot>
  <razor-slot name="footer"><!-- Authored content --></razor-slot>
</cm-document-layout>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `layout` | enum | No | `"content"` | `"content"`, `"sidebar-content"`, `"sidebar-content-aside"` | — |
| `as` | string | No | `"div"` | — | — |
| `fill-viewport` | boolean | No | `false` | — | — |
| `edge-notches` | boolean | No | `false` | — | — |
| `show-subheader` | boolean | No | `true` | — | — |
| `show-content-subheader` | boolean | No | `true` | — | — |
| `sticky-header` | boolean | No | `false` | — | — |
| `sticky-sidebar` | boolean | No | `false` | — | — |
| `sticky-aside` | boolean | No | `false` | — | — |

**Slots**

- `default` (required) — Document body.
- `header` — Document header.
- `subheader` — Secondary bar below the header.
- `sidebar` — Chapter navigation.
- `aside` — Contextual panel, such as an on-this-page list.
- `footer` — Document footer.

**States.** default.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Drawer

A modal sheet at a logical inline edge or the top or bottom of the viewport.

Tag `<cm-drawer>`. Runtime `drawer`.

**Without JavaScript.** Provide the same required navigation or action through a normal route.

**Accessibility.** Name the drawer and check Escape, focus, viewport fit and inert background.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/drawer) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/drawer/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=drawer%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-drawer :id="$example['id']" :title="$example['title']">
  <!-- Authored content -->
</cm-drawer>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | — |
| `title` | string | No | — | — | — |
| `description` | nullable | No | `null` | — | — |
| `open` | boolean | No | `false` | — | — |
| `default-open` | boolean | No | `false` | — | — |
| `side` | enum | No | `"end"` | `"start"`, `"end"`, `"left"`, `"right"`, `"top"`, `"bottom"` | — |
| `aria-label` | string | No | — | — | — |
| `aria-labelledby` | string | No | — | — | — |
| `aria-describedby` | string | No | — | — | — |
| `close-label` | string | No | `"Close"` | — | — |
| `dismissible` | boolean | No | `true` | — | — |
| `closable` | boolean | No | `true` | — | — |
| `close-on-escape` | boolean | No | `true` | — | — |
| `close-on-overlay-click` | boolean | No | `false` | — | — |
| `focus-drawer` | boolean | No | `false` | — | — |
| `offset-top` | nullable-css-length | No | — | — | — |
| `body-padding` | nullable-css-length | No | — | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"`, `"full"` | — |
| `dividers` | boolean | No | `false` | — | — |
| `rounded` | boolean | No | `false` | — | — |

**Slots**

- `default`
- `header`
- `description`
- `actions`
- `footer`

**Events**

- `openChange` — Reports the next modal state.

**States.** `closed`, `open`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Dropdown

A native button disclosure containing an action Menu.

Tag `<cm-dropdown>`. Runtime `dropdown menu`.

**Without JavaScript.** Expose essential actions in a list or a separate page.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Use a trusted default slot to author menu items or pass structured item data. A named trigger slot provides the native trigger content.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/dropdown) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/dropdown/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=dropdown%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-dropdown :id="$example['id']" :label="$example['label']" :items="$example['items']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | — |
| `label` | string | Yes | — | — | — |
| `items` | collection | No | — | — | — |
| `open` | boolean | No | — | — | — |
| `default-open` | boolean | No | `false` | — | — |
| `close-on-select` | boolean | No | `true` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `placement` | enum | No | `"bottom-start"` | `"bottom-start"`, `"bottom-end"` | — |
| `variant` | enum | No | `"default"` | `"default"`, `"pills"` | — |

**Slots**

- `trigger` — Trusted visible content inside the owned trigger button.
- `default` — Trusted action content inside the owned menu.

**Events**

- `openChange` — Reports the next disclosure state.
- `select` — Reports the selected enabled Menu item id.

**States.** `closed`, `open`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## ErrorLayout

A centered error page with an optional code, explanation and recovery actions.

Tag `<cm-error-layout>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/error-layout) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/error-layout/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=error-layout%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-error-layout :code="$example['code']" :title="$example['title']" :description="$example['description']">
  <razor-slot name="actions"><!-- Authored content --></razor-slot>
</cm-error-layout>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"section"` | — | — |
| `code` | nullable | No | `null` | — | — |
| `title` | nullable-string | No | `null` | — | — |
| `description` | nullable-string | No | `null` | — | — |
| `fill-viewport` | boolean | No | `true` | — | — |
| `centered` | boolean | No | `true` | — | — |
| `surface` | boolean | No | `true` | — | — |

**Slots**

- `code`
- `title`
- `description`
- `actions`

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Field

A form-field layout that associates one control with visible label, help, required, and error content.

Tag `<cm-field>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Associate the label, error and description with the correct native control.

**Razor adaptation.** Supply a stable control-id. Author the control ID, native required state and validation relationships explicitly. The field never mutates the contents of its slot.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/field) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/field/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=field%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-field :control-id="$example['controlId']" :label="$example['label']">
  <!-- Authored content -->
</cm-field>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `control-id` | string | No | — | — | Stable id of the single control labelled by this field. The Vue adapter generates an SSR-safe id when omitted. |
| `label` | nullable | No | `null` | — | Fallback visible label used when the label slot is absent. |
| `description` | nullable | No | `null` | — | Fallback help text used when the description slot is absent. |
| `error` | nullable | No | `null` | — | Fallback validation message used when the error slot is absent. |
| `invalid` | boolean | No | `false` | — | Marks the field invalid even when no error content is rendered. |
| `required` | boolean | No | `false` | — | Displays a visual required marker; native control state remains explicit. |
| `label-placement` | enum | No | `"top"` | `"top"`, `"floating"` | — |
| `floating-variant` | enum | No | `"in"` | `"in"`, `"on"`, `"over"` | — |

**Slots**

- `default` (required) — The single native or component form control.
- `label` — Visible label content that takes precedence over the label prop.
- `description` — Help content that takes precedence over the description prop.
- `error` — Validation content that takes precedence over the error prop.

**States.** `default`, `required`, `invalid`, `floating`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Fieldset

A named native fieldset with shared description and validation relationships.

Tag `<cm-fieldset>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/fieldset) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/fieldset/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=fieldset%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-fieldset :id="$example['id']" :label="$example['label']">
  <!-- Authored content -->
</cm-fieldset>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | Stable native id used to derive supporting-region ids. |
| `label` | string | Yes | — | — | Fallback visible legend used when the legend slot is absent. |
| `description` | nullable | No | `null` | — | Fallback help text used when the description slot is absent. |
| `error` | nullable | No | `null` | — | Fallback validation message used when the error slot is absent. |
| `invalid` | boolean | No | `false` | — | Marks the group invalid even when no error content is rendered. |

**Slots**

- `default` (required) — Trusted grouped form controls with derived accessibility metadata.
- `legend` — Trusted visible legend content that takes precedence over label.
- `description` — Trusted help content that takes precedence over description.
- `error` — Trusted validation content that takes precedence over error.

**States.** `default`, `invalid`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## FooterArea

A semantic footer region.

Tag `<cm-footer-area>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/footer-area) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/footer-area/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=footer-area%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-footer-area>
  <!-- Authored content -->
</cm-footer-area>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"footer"` | — | — |

**Slots**

- `default` (required)

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## FormLayout

Layout for related fields that preserves source order and native form behavior.

Tag `<cm-form-layout>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/form-layout) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/form-layout/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=form-layout%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-form-layout :mode="$example['mode']" :label-width="$example['labelWidth']">
  <!-- Authored content -->
</cm-form-layout>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `mode` | enum | No | `"stacked"` | `"stacked"`, `"horizontal"`, `"responsive"` | — |
| `label-width` | nullable-css-length | No | `"minmax(10rem, 25%)"` | — | — |

**Slots**

- `default` — Field wrappers to arrange.

**States.** `stacked`, `horizontal`, `responsive`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Grid

An auto-fitting responsive grid using the shared minimum item size.

Tag `<cm-grid>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/grid) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/grid/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=grid%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-grid>
  <!-- Authored content -->
</cm-grid>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `element` | enum | No | `"div"` | `"div"`, `"section"`, `"ul"`, `"ol"` | — |

**Slots**

- `default` (required) — Trusted grid items.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## GroupBox

A titled fieldset with an optional disclosure that omits collapsed form controls from validation and submission.

Tag `<cm-group-box>`. Runtime `group-box for disclosure`.

**Without JavaScript.** An initially expanded panel stays usable. Keep required form controls visible until the script loads.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Supply id for deterministic cross-render relations; create a new registry per request when using generated IDs.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/group-box) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/group-box/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=group-box%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-group-box :title="$example['title']" :collapsible="$example['collapsible']">
  <!-- Authored content -->
</cm-group-box>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `title` | nullable-string | No | — | — | — |
| `collapsible` | boolean | No | `false` | — | — |
| `collapsed` | boolean | No | — | — | — |
| `default-collapsed` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |

**Slots**

- `default` — Grouped content and form controls.
- `title` — Custom legend or disclosure name.
- `toggleIcon` — Decorative content before the disclosure name.

**Events**

- `collapsedChange` — Reports the new disclosure state.

**States.** `default`, `collapsed`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## HeaderArea

A header landmark with optional sticky placement.

Tag `<cm-header-area>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/header-area) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/header-area/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=header-area%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-header-area>
  <!-- Authored content -->
</cm-header-area>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"header"` | — | — |
| `sticky` | boolean | No | `true` | — | — |

**Slots**

- `default` (required)

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Icon

Draws generated icon geometry. Neither adapter renders an icon: the geometry is precomputed from one source and both emit it, so there is no second drawing engine to drift. Without a label the icon is hidden from assistive technology, which is right for decoration.

Tag `<cm-icon>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Decorative icons are hidden from accessibility APIs. Give meaningful standalone icons a label.

**Razor adaptation.** Pass a name from the shipped icon catalog. Geometry is package data and never accepted as an application prop.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/icon) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/icon/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=icon%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-icon :icon="$example['icon']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `icon` | string | Yes | — | — | Icon name on the Razor side; the imported geometry in Vue. |
| `family` | enum | No | `"classic"` | `"classic"`, `"duotone"` | — |
| `variant` | enum | No | `"regular"` | `"solid"`, `"regular"`, `"light"`, `"thin"` | — |
| `label` | nullable | No | `null` | — | An accessible name. Without one the icon is aria-hidden. |

**States.** default.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## IconButton

A square native button for one trusted icon with a required accessible label.

Tag `<cm-icon-button>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Supply the visible or otherwise meaningful accessible label for the action; the child icon is decorative.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/icon-button) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/icon-button/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=icon-button%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-icon-button :label="$example['label']">
  <!-- Authored content -->
</cm-icon-button>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `label` | string | Yes | — | — | Non-empty accessible name owned by the button. |
| `variant` | enum | No | `"ghost"` | `"primary"`, `"secondary"`, `"success"`, `"info"`, `"warn"`, `"help"`, `"danger"`, `"contrast"`, `"ghost"` | Visual action emphasis. |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | Square control and icon size. |
| `type` | enum | No | `"button"` | `"button"`, `"submit"`, `"reset"` | Native button type. |
| `disabled` | boolean | No | `false` | — | Prevents activation using the native disabled state. |

**Slots**

- `default` (required) — Trusted icon content hidden from assistive technology by the component-owned wrapper.

**Events**

- `click` — Native click activation from the enabled button.

**States.** `default`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Inline

A wrapping horizontal flow primitive with centered cross-axis alignment.

Tag `<cm-inline>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/inline) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/inline/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=inline%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-inline>
  <!-- Authored content -->
</cm-inline>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `element` | enum | No | `"div"` | `"div"`, `"nav"`, `"ul"` | — |
| `wrap` | boolean | No | `true` | — | — |

**Slots**

- `default` (required) — Trusted inline items.

**States.** `default`, `nowrap`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Input

A native single-line input with shared sizing and invalid presentation.

Tag `<cm-input>`. Runtime `input for clear or password reveal`.

**Without JavaScript.** Native entry, validation and submission work. Clear and reveal require JavaScript.

**Accessibility.** Label the native control. Give optional actions specific accessible names.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/input) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/input/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=input%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-input :aria-label="$example['aria-label']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `value` | string | No | `""` | — | Current string value mapped to each platform's native form convention. |
| `type` | enum | No | `"text"` | `"text"`, `"email"`, `"number"`, `"password"`, `"search"`, `"tel"`, `"url"` | Approved native single-line input type. |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | Shared control height and spacing scale. |
| `invalid` | boolean | No | `false` | — | Exposes invalid presentation and aria-invalid state. |
| `disabled` | boolean | No | `false` | — | Maps to the native disabled attribute. |
| `readonly` | boolean | No | `false` | — | Maps to the native readonly attribute. |
| `required` | boolean | No | `false` | — | Maps to the native required attribute. |
| `clearable` | boolean | No | `false` | — | Adds an accessible action that clears an editable non-empty value. |
| `password-reveal` | boolean | No | `false` | — | Adds a visibility toggle when type is password. |
| `clear-label` | string | No | `"Clear input"` | — | Accessible label for the clear action. |
| `show-password-label` | string | No | `"Show password"` | — | Accessible label for revealing a password. |
| `hide-password-label` | string | No | `"Hide password"` | — | Accessible label for concealing a revealed password. |

**Slots**

- `leading` — Trusted decorative or labelled content before the input.
- `trailing` — Trusted decorative or labelled content after the input and before actions.

**Events**

- `input` — Native input event carrying the current DOM value.
- `change` — Native committed-value change event.

**States.** `default`, `disabled`, `readonly`, `invalid`, `password-visible`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Link

A native anchor with finite underline and tone presentation.

Tag `<cm-link>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/link) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/link/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=link%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-link :href="$example['href']">
  <!-- Authored content -->
</cm-link>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `href` | string | Yes | — | — | — |
| `underline` | enum | No | `"none"` | `"none"`, `"hover"`, `"always"` | — |
| `tone` | enum | No | `"default"` | `"default"`, `"muted"` | — |

**Slots**

- `default` (required) — Accessible trusted link content.

**Events**

- `click` — Native anchor click event.

**States.** `default`, `muted`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Menu

A keyboard-navigable application action menu.

Tag `<cm-menu>`. Runtime `menu`.

**Without JavaScript.** Native links remain usable. Expose essential commands as separate links or forms.

**Accessibility.** Use menu semantics for actions, nav semantics for general site navigation.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/menu) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/menu/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=menu%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-menu :items="$example['items']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `items` | collection | Yes | — | — | — |
| `aria-label` | string | No | `"Actions"` | — | — |

**Slots**

- `item{UpperCamelId}` — Trusted per-item content inside the component-owned action or link shell.

**Events**

- `select` — Reports the activated enabled item id.
- `closeRequest` — Requests closure after Escape without owning disclosure state.

**States.** `default`, `active`, `disabled`, `danger`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## MenuBar

A horizontal bar of menus. role=menubar with nested role=menu submenus, where the same arrow means different things along the bar and inside a submenu.

Tag `<cm-menu-bar>`. Runtime `menu-bar`.

**Without JavaScript.** Provide ordinary links or forms for essential submenu content.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Use final href strings and named packaged leading-icon values. The Item slot supplies trusted content; Vue component and router objects are platform-specific.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/menu-bar) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/menu-bar/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=menu-bar%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-menu-bar :items="$example['items']" :open-path="$example['openPath']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `items` | collection | Yes | — | — | — |
| `open-path` | nullable | No | `null` | — | The branch values from the bar down to the open submenu. |
| `model-value` | nullable-string | No | — | — | The controlled selected leaf. |
| `default-value` | nullable-string | No | `null` | — | The initial selected leaf. |
| `variant` | enum | No | `"default"` | `"default"`, `"pills"` | — |
| `aria-label` | string | No | `"Main menu"` | — | — |

**Slots**

- `item{UpperCamelValue}` — Trusted content replacing one item's label.

**Events**

- `select` — Reports the activated leaf value.
- `change` — Reports the selected leaf value.
- `openPathChange` — Reports the open branch path.

**States.** `default`, `open`, `active`, `disabled`, `pills`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## NavMenu

A nested navigation menu. Branches expand in place, the path to the active item is opened for it, and collapsed sublists stay in the markup until reopened.

Tag `<cm-nav-menu>`. Runtime `nav-menu`.

**Without JavaScript.** Server-open branches and links remain available. Provide links to other essential sections.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Pass final href strings, packaged icon names via leading-icon, and stable active item values.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/nav-menu) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/nav-menu/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=nav-menu%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-nav-menu :items="$example['items']" :value="$example['value']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `items` | collection | Yes | — | — | — |
| `value` | nullable | No | `null` | — | The active item, marked with aria-current=page. |
| `default-value` | nullable | No | `null` | — | The initial active item when no controlled value is supplied. |
| `expanded-values` | nullable | No | `null` | — | Open branches. Null lets the menu open the path to the active item itself. |
| `expand-mode` | enum | No | `"multiple"` | `"multiple"`, `"single"` | — |
| `variant` | enum | No | `"sidebar"` | `"sidebar"`, `"inline"`, `"pills"` | — |
| `compact` | boolean | No | — | — | Overrides automatic compact presentation for a sidebar. |
| `aria-label` | string | No | `"Main navigation"` | — | — |

**Slots**

- `item{UpperCamelValue}` — Trusted content replacing one item's label, which is where a leading icon goes.

**Events**

- `valueChange` — Reports the selected item value.
- `expandedChange` — Reports the open branch values.

**States.** `default`, `expanded`, `active`, `disabled`, `pills`, `compact`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## PageHeader

A page heading and optional description, breadcrumb navigation, and associated actions.

Tag `<cm-page-header>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/page-header) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/page-header/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=page-header%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-page-header :title="$example['title']" :description="$example['description']">
  <razor-slot name="actions"><!-- Authored content --></razor-slot>
</cm-page-header>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `title` | nullable-string | No | — | — | — |
| `description` | nullable-string | No | — | — | — |
| `breadcrumbs` | collection | No | — | — | — |
| `heading-level` | enum | No | `1` | `1`, `2`, `3`, `4`, `5`, `6` | — |

**Slots**

- `title` — Content of the semantic page heading.
- `description` — Supplementary content beneath the heading.
- `breadcrumbs` — Breadcrumb navigation above the heading.
- `actions` — Page actions placed beside the heading on wide layouts.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Popover

A non-modal button disclosure for supplemental interactive content.

Tag `<cm-popover>`. Runtime `popover`.

**Without JavaScript.** Give users an inline or navigable path to important content.

**Accessibility.** Pair the trigger and panel, set the intended focus policy, and check dismissal.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/popover) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/popover/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=popover%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-popover :id="$example['id']" :label="$example['label']">
  <!-- Authored content -->
</cm-popover>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | — |
| `label` | string | Yes | — | — | — |
| `open` | boolean | No | `false` | — | — |
| `default-open` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `close-on-outside-click` | boolean | No | `true` | — | — |
| `close-on-escape` | boolean | No | `true` | — | — |
| `focus-on-open` | boolean | No | `false` | — | — |
| `placement` | enum | No | `"bottom-start"` | `"top"`, `"bottom-start"`, `"bottom-end"` | — |

**Slots**

- `default`
- `trigger`

**Events**

- `openChange` — Reports the next disclosure state.

**States.** `closed`, `open`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## ProgressBar

A labelled linear indicator for determinate or indeterminate progress.

Tag `<cm-progress-bar>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/progress-bar) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/progress-bar/cases/determinate.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=progress-bar%2Fdeterminate)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-progress-bar :label="$example['label']" :value="$example['value']" :show-value="$example['showValue']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `label` | string | No | `"Progress"` | — | — |
| `value` | number | No | `0` | — | — |
| `max` | number | No | `100` | — | — |
| `indeterminate` | boolean | No | `false` | — | — |
| `show-value` | boolean | No | `false` | — | — |
| `height` | nullable-css-length | No | `null` | — | — |
| `striped` | boolean | No | `false` | — | — |
| `animated` | boolean | No | `false` | — | — |
| `tone` | enum | No | `"primary"` | `"neutral"`, `"primary"`, `"success"`, `"info"`, `"warning"`, `"help"`, `"danger"`, `"contrast"` | — |

**States.** `determinate`, `indeterminate`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## ProgressSpinner

A labelled circular indicator for indeterminate progress.

Tag `<cm-progress-spinner>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/progress-spinner) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/progress-spinner/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=progress-spinner%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-progress-spinner :label="$example['label']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `label` | string | Yes | — | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `stroke-width` | number | No | `4` | — | — |
| `tone` | enum | No | `"primary"` | `"neutral"`, `"primary"`, `"success"`, `"info"`, `"warning"`, `"help"`, `"danger"`, `"contrast"` | — |

**States.** `indeterminate`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Radio

One labeled native option in a same-name radio group.

Tag `<cm-radio>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/radio) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/radio/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=radio%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-radio :label="$example['label']" :value="$example['value']" :name="$example['name']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `checked` | boolean | No | `false` | — | — |
| `value` | string | Yes | — | — | — |
| `label` | string | No | `""` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `invalid` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `required` | boolean | No | `false` | — | — |

**Slots**

- `default` — Visible trusted option label content.

**Events**

- `change` — Native change event emitted when the option becomes selected.

**States.** `default`, `checked`, `disabled`, `invalid`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Section

An inset content region with an optional shared surface treatment.

Tag `<cm-section>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/section) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/section/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=section%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-section>
  <!-- Authored content -->
</cm-section>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `element` | enum | No | `"section"` | `"section"`, `"div"`, `"article"`, `"aside"` | — |
| `surface` | boolean | No | `false` | — | — |

**Slots**

- `default` (required) — Trusted section content.

**States.** `default`, `surface`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Select

A component-owned single-value select control.

Tag `<cm-select>`. Runtime `select`.

**Without JavaScript.** The current value is visible. Provide a native select or server form to change a required value.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Provide id explicitly. The published combobox state uses a named hidden field, while server validation enforces required selection. Use a native select for native browser validation.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/select) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/select/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=select%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-select :id="$example['id']" :options="$example['options']" :placeholder="$example['placeholder']" :required="$example['required']" :name="$example['name']" :aria-label="$example['aria-label']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | Yes | — | — | Names the trigger; the listbox derives its own identifier from it. |
| `options` | collection | Yes | — | — | — |
| `value` | string | No | `""` | — | — |
| `placeholder` | nullable | No | `null` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `invalid` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `required` | boolean | No | `false` | — | — |
| `clearable` | boolean | No | `false` | — | — |
| `clear-label` | string | No | `"Clear selection"` | — | — |
| `placement` | enum | No | `"bottom-start"` | `"bottom-start"`, `"bottom-end"` | — |
| `teleport-to` | string | No | — | — | — |
| `disable-teleport` | boolean | No | `false` | — | — |

**Slots**

- `leading` — Trusted content rendered before the value.
- `trailing` — Trusted content rendered after the value.

**Events**

- `valueChange` — Reports the selected native string value.

**States.** `default`, `selected`, `open`, `invalid`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## SetupLayout

A centred panel for a setup or onboarding step, with a heading, body and actions. Enter advances and Escape goes back, except where the focused control needs those keys itself.

Tag `<cm-setup-layout>`. Runtime `setup-layout with keyboard navigation enabled`.

**Without JavaScript.** Use a native form submit button and back link to complete a wizard.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/setup-layout) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/setup-layout/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=setup-layout%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-setup-layout :title="$example['title']" :description="$example['description']">
  <!-- Authored content -->
  <razor-slot name="actions"><!-- Authored content --></razor-slot>
</cm-setup-layout>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `title` | nullable | No | `null` | — | — |
| `description` | nullable | No | `null` | — | — |
| `aside-position` | enum | No | `"left"` | `"left"`, `"right"` | — |
| `keyboard-navigation` | boolean | No | `true` | — | — |

**Slots**

- `default` (required) — Step content.
- `brand`
- `toolbar`
- `aside`
- `title` — Replaces the title prop.
- `description` — Replaces the description prop.
- `actions` — Controls that advance or go back.
- `footer`

**Events**

- `next` — Enter was pressed somewhere it means advance.
- `back` — Escape was pressed.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## SidebarArea

A sidebar region with a padded interior.

Tag `<cm-sidebar-area>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/sidebar-area) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/sidebar-area/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=sidebar-area%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-sidebar-area>
  <!-- Authored content -->
</cm-sidebar-area>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `as` | string | No | `"aside"` | — | — |
| `appearance` | enum | No | `"default"` | `"default"`, `"plain"` | — |

**Slots**

- `default` (required)

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Skeleton

A decorative loading placeholder with optional motion.

Tag `<cm-skeleton>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/skeleton) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/skeleton/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=skeleton%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-skeleton />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `min-height` | nullable-css-length | No | `null` | — | — |
| `radius` | enum | No | `"surface"` | `"control"`, `"surface"`, `"round"` | — |
| `animated` | boolean | No | `true` | — | — |

**States.** `default`, `animated`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## SkeletonGate

A placeholder that reserves space and keeps loading content inert until it is ready.

Tag `<cm-skeleton-gate>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Mark the loading region busy and reserve structure separately from the decorative skeleton.

**Razor adaptation.** SSR chooses loading or ready. preserve-last-height is unsupported because measuring a previous browser frame is adapter-specific.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/skeleton-gate) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/skeleton-gate/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=skeleton-gate%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-skeleton-gate :min-height="$example['minHeight']">
  <!-- Authored content -->
</cm-skeleton-gate>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `ready` | boolean | No | `false` | — | — |
| `min-height` | nullable-css-length | No | — | — | — |
| `reserve-height` | nullable-css-length | No | — | — | — |
| `preserve-last-height` | boolean | No | `false` | — | — |
| `normalize-content-spacing` | boolean | No | `false` | — | — |
| `radius` | nullable-css-length | No | — | — | — |
| `fade-duration` | number | No | `220` | — | — |

**Slots**

- `default` — Content that is available when ready.
- `skeleton` — Decorative loading placeholder.

**States.** `loading`, `ready`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Stack

A vertical flow primitive with a shared layout gap.

Tag `<cm-stack>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/stack) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/stack/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=stack%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-stack>
  <!-- Authored content -->
</cm-stack>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `element` | enum | No | `"div"` | `"div"`, `"section"`, `"ul"`, `"ol"` | — |

**Slots**

- `default` (required) — Trusted stack items.

**States.** `default`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Stepper

A navigable sequence of steps. Each step reads as complete, current or upcoming relative to the active one, and a disabled step stays disabled wherever it sits.

Tag `<cm-stepper>`. Runtime `stepper`.

**Without JavaScript.** Use an ordered description of the steps and native navigation when changing steps is required.

**Accessibility.** The active step uses aria-current=step. Validate keyboard roving focus and disabled items.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/stepper) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/stepper/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=stepper%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-stepper :items="$example['items']" :value="$example['value']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `items` | collection | Yes | — | — | — |
| `value` | nullable | No | `null` | — | The active step. An unknown or disabled value falls back to the first enabled step. |
| `model-value` | string | No | — | — | Authoritative Vue active step. |
| `default-value` | string | No | — | — | Initial Vue active step. |
| `orientation` | enum | No | `"horizontal"` | `"horizontal"`, `"vertical"` | — |
| `content-position` | enum | No | `"bottom"` | `"bottom"`, `"inline"`, `"above"`, `"below"`, `"start"`, `"end"` | — |
| `aria-label` | string | No | `"Progress"` | — | — |

**Events**

- `valueChange` — Reports the newly active step value.
- `change` — Vue historical name for a step activation.

**States.** `complete`, `current`, `upcoming`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Switch

A labeled native checkbox presented with switch semantics.

Tag `<cm-switch>`. Runtime `switch`.

**Without JavaScript.** The native checkbox still toggles and submits. Runtime synchronizes the explicit aria-checked state.

**Accessibility.** Label the native checkbox and test unchecked, checked and disabled state.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/switch) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/switch/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=switch%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-switch :label="$example['label']" :name="$example['name']" :value="$example['value']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `checked` | boolean | No | `false` | — | — |
| `value` | string | No | `"on"` | — | — |
| `label` | string | No | `""` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `invalid` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `required` | boolean | No | `false` | — | — |

**Slots**

- `default` — Visible trusted setting label content.
- `thumb` — Decorative trusted thumb content. Vue receives the current checked state.

**Events**

- `change` — Native change event carrying the current checked state.

**States.** `default`, `checked`, `disabled`, `invalid`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Table

A responsive semantic table frame for authored rows and columns.

Tag `<cm-table>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/table) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/table/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=table%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-table :caption="$example['caption']">
  <razor-slot name="header"><!-- Authored content --></razor-slot>
  <!-- Authored content -->
</cm-table>
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `caption` | string | No | `""` | — | — |
| `density` | enum | No | `"default"` | `"default"`, `"compact"` | — |
| `striped` | boolean | No | `false` | — | — |
| `column-dividers` | boolean | No | `false` | — | — |
| `sticky-header` | boolean | No | `false` | — | — |

**Slots**

- `caption` — Trusted caption content that replaces the caption prop.
- `header` — Trusted table header rows.
- `default` — Trusted table body rows.
- `footer` — Trusted table footer rows.

**States.** `default`, `compact`, `striped`, `column-dividers`, `sticky-header`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## TableOfContents

A nav of anchor links to headings on the page. It works without JavaScript through native anchor navigation; smooth scrolling and a header offset are an enhancement layered over that.

Tag `<cm-table-of-contents>`. Runtime `table-of-contents for smooth or offset scrolling`.

**Without JavaScript.** The native same-page anchors remain usable.

**Accessibility.** Label the landmark and ensure each anchor resolves to a unique heading.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/table-of-contents) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/table-of-contents/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=table-of-contents%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-table-of-contents :items="$example['items']" :active-id="$example['activeId']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `items` | collection | Yes | — | — | — |
| `active-id` | nullable | No | `null` | — | The heading currently in view, marked with aria-current. |
| `aria-label` | string | No | `"Table of contents"` | — | — |
| `smooth` | boolean | No | `false` | — | — |
| `scroll-offset` | number | No | `0` | — | Pixels to leave above the heading, for a sticky header. |
| `variant` | enum | No | `"default"` | `"default"`, `"pills"` | — |

**States.** `default`, `active`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Tabs

Automatically activated horizontal tabs with related panels.

Tag `<cm-tabs>`. Runtime `tabs`.

**Without JavaScript.** The authored initial panel remains visible. Use links or ordinary sections for access to other essential content.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

**Razor adaptation.** Use static item-specific slots, and author stable tabId and panelId values for external relationships.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/tabs) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/tabs/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=tabs%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-tabs :id="$example['id']" :items="$example['items']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | No | — | — | — |
| `scroll-controls` | boolean | No | — | — | Include the initially hidden scroll buttons in rendered markup. |
| `items` | collection | Yes | — | — | — |
| `value` | nullable | No | `null` | — | — |
| `default-value` | nullable | No | `null` | — | — |

**Slots**

- `tab` — Shared fallback inside a tab button, with item, isActive and index.
- `panel` — Shared fallback for the active panel, with activeValue.
- `tab{UpperCamelValue}` — Trusted content inside an item tab.
- `panel{UpperCamelValue}` — Trusted content inside an item panel.

**Events**

- `change` — Vue historical name for an enabled tab activation.
- `valueChange` — Reports the selected enabled tab value.

**States.** `default`, `selected`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Textarea

A native multiline text control with shared sizing and validation presentation.

Tag `<cm-textarea>`. Runtime none for this component.

**Without JavaScript.** The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.

**Accessibility.** Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/textarea) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/textarea/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=textarea%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-textarea :aria-label="$example['aria-label']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `value` | string | No | `""` | — | — |
| `size` | enum | No | `"md"` | `"sm"`, `"md"`, `"lg"` | — |
| `invalid` | boolean | No | `false` | — | — |
| `disabled` | boolean | No | `false` | — | — |
| `readonly` | boolean | No | `false` | — | — |
| `required` | boolean | No | `false` | — | — |

**Events**

- `input` — Native input event carrying the current DOM value.
- `change` — Native committed-value change event.

**States.** `default`, `disabled`, `readonly`, `invalid`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## ThemeSwitch

A three-state theme preference: an explicit light, an explicit dark, or deferring to the operating system. Native radios carry the semantics, so the control works inside a form with no JavaScript. The chosen mode is written to the document root verbatim, `system` included, because the stylesheet resolves that case through a media query.

Tag `<cm-theme-switch>`. Runtime `theme-switch`.

**Without JavaScript.** Choose an ordinary preference form or let system CSS determine the page theme.

**Accessibility.** Use a named radio group and let CSS express light, dark and system.

**Razor adaptation.** An explicit null model-value defers to the system. The cookie-name prop selects the same preference key read by Theme::modeFromCookie; use a valid cookie token.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/theme-switch) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/theme-switch/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=theme-switch%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-theme-switch :model-value="$example['modelValue']" :options="$example['options']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `options` | collection | No | — | — | — |
| `model-value` | nullable | No | `null` | — | The chosen mode. Anything that is not light, dark or system falls back to system. |
| `name` | string | No | `"cm-theme"` | — | — |
| `legend` | string | No | `"Theme"` | — | — |
| `cookie-name` | string | No | `"cm-theme"` | — | — |

**Events**

- `themeChange` — Reports the newly chosen mode.

**States.** `checked`, `disabled`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).

## Tooltip

A focus and hover explanation for a native button or an authored trigger.

Tag `<cm-tooltip>`. Runtime `tooltip`.

**Without JavaScript.** Important information belongs in visible text or a native control's accessible name.

**Accessibility.** The tooltip also opens with keyboard focus, dismisses on Escape and does not hold focus.

**Razor adaptation.** For a native trigger supplied as the default slot, author cm-tooltip__trigger, data-cm-tooltip-custom-trigger and aria-describedby with the id suffixed by -tooltip. A named trigger slot supplies content for the generated button.

[Canonical contract and cases](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/tooltip) · [example input](https://github.com/codemonster-ru/ui/tree/492a5d7eee84ebe1b4547f9c9882fd619a44c69e/contracts/tooltip/cases/default.case.json) · [open in the local gallery](http://127.0.0.1:8128/?case=tooltip%2Fdefault)

Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.

```html
<cm-tooltip :id="$example['id']" :label="$example['label']" :content="$example['content']" />
```

| Razor prop | Type | Required | Default | Values | Purpose |
| --- | --- | --- | --- | --- | --- |
| `id` | string | No | — | — | — |
| `label` | string | No | — | — | — |
| `content` | string | No | — | — | — |
| `text` | string | No | — | — | — |
| `open-delay` | number | No | — | — | — |
| `teleport-to` | string | No | — | — | — |
| `disable-teleport` | boolean | No | `false` | — | — |
| `default-visible` | boolean | No | `false` | — | — |
| `placement` | enum | No | `"top"` | `"top"`, `"bottom"`, `"start"`, `"end"` | — |
| `delay` | enum | No | `"short"` | `"none"`, `"short"`, `"long"` | — |

**Slots**

- `default`
- `trigger`
- `content`

**States.** `hidden`, `visible`.

**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).
