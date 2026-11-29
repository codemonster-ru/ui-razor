# Platform integration

## Props, attributes and slots

Use kebab-case props on `cm-*` tags. Quoted attributes are strings, bare
boolean props mean true, and PHP expressions supply other types. Prefer
`:value="$value"` and `required` or `:required="$required"`.
Razor supports default content and direct `<razor-slot name="header">`
children. Named slots capture the authoring template's scope. Use explicit
item data and trusted item-specific content for components with Vue scoped slots.

Ordinary attributes go to the semantic root. For Input, Textarea, Checkbox,
Radio, Switch, Select and DatePicker `id`, `aria-*` and form metadata refer
to the native input or the focusable trigger. The compound controls
propagate `name` to their submission field and `form` to the relevant
native element. Keep compound DatePicker instances inside their form when
using ranges or multiple dates. Upstream templates own the control
relationships, types and runtime hooks. Supply deterministic IDs for repeated
controls. Forward only author-controlled attribute collections.

Use a finite design token or supported typed length for style props. Forwarded
`style` supports a small set of bounded layout lengths. For other styling,
use an application stylesheet with a deliberate class. Boolean HTML
attributes use presence, while ARIA and data booleans use string tokens.
Names and dimensions are validated. URI sinks allow relative paths and
HTTP(S); `mailto` and `tel` are also supported for links. Protocol-relative
and ambiguous encoded schemes are rejected. New-context links include
`noopener noreferrer`.

## Vanilla Runtime

Publish the package and import the generated ESM on interactive pages:

```js
import { createRuntime } from '/ui/2.0.0/js/runtime.mjs';

const root = document.querySelector('main');
if (root) {
  const runtime = createRuntime();
  const dispose = runtime.observe(root);
  window.addEventListener('pagehide', () => {
    dispose();
    runtime.stop(root);
  }, { once: true });
}
```

Use `runtime.start(root)` for static DOM, `observe` for a scope with
server-inserted fragments, and the returned disposer for observer cleanup.
There is one runtime owner per DOM scope. The upstream runtime manages
deduplication, teardown, dynamic insertion and framework ownership. In a
mixed app, Vue claims its own roots through its established protocol. Select
`runtime-forms.mjs` for the standard input, checkbox, switch, select and
date-picker controllers only. Consumers with an existing build can import and
register individual upstream factories from the exact compatible cohort.

For a dialog, wire the application's trigger to a
`cm:dialog-open-request` event on the target dialog. Use the native close
control, `cm:dialog-close-request`, and `cm:dialog-open-change` where needed.
Application requests, routing, mutations and loading state remain application
responsibilities. The runtime owns the focus trap, keyboard handling,
positioning and state changes for its controllers.

## Forms, with and without JavaScript

Native form controls render meaningful labels and initial state in HTML.
Place forms and CSRF values at the application boundary. Render server
validation messages through Field and connect the actual control with
`aria-describedby`, `aria-invalid` and its stable ID.

The enhanced Select and single-value DatePicker submit one successful field
per enabled, named control. Disabled controls omit their values. Readonly
dates preserve their value. Range and multiple DatePicker modes submit one
field per chosen entry, in order. Use an array name such as
`arrival_dates[]` if PHP's form decoder should keep all values. Keep compound
controls within their form, and run server validation on every write.
The hidden field does not implement native constraint validation. Provide a
native `select`, `input type="date"`, or a server-side form for editing
required fields if JavaScript is absent or the runtime fails to load. The
gallery's form example shows both paths.

## Themes and compositions

The application sets `data-cm-theme` on the root from a validated
`light`, `dark`, or `system` preference. The system mode uses CSS media
queries before scripts load. ThemeSwitch with the published controller
writes the preference. Treat any cookie-dependent HTML as a deliberate
cache variation. The server helper `Codemonster\Ui\Support\Theme` is the
equivalent of a ThemeProvider for the documented preference contract.

- **ConfirmDialog** uses Dialog, labelled actions and a trusted application
  form. Provide a direct server confirmation path when required.
- **Card regions** use `header`, default body and `footer` slots.
- **MenuItem** is a Menu item record or item-specific trusted slot.
- **DataTablePagination** uses DataTable's pagination region, or authored
  links and a server page-size form.
- **Panel** uses Card for static content or GroupBox for disclosure.
- **SkeletonGate** renders the initial loading or ready state. Keep previous
  height measurement and reactive transitions in a client-owned adapter.

## Bundled resources, ingress and CSP

`resources/assets/manifest.json` lists the compiled artifact graph, source
cohort and SHA-256 for each file. The publisher checks every input before
exposing the directory, stages files next to the final destination, and
activates the graph with a single rename. Repeating publication to a
byte-identical directory is safe. An existing different release directory
fails; switch the application to a distinct immutable path. Restore the
previous application and asset roots together on rollback. Consumers with
their own asset pipeline must use the compatible recorded cohort, preserve the
graph, and qualify their own serving paths.

Serve `.mjs` files with a JavaScript media type such as `application/javascript`.
Serve local external scripts with `script-src 'self'`. CSS files use
`style-src 'self'`. Components with canonical inline styles, dimensions,
or icon style properties require an explicit `style-src-attr` decision.
For a policy with `style-src-attr 'none'`, qualify the selected components
and avoid inline-style-dependent variants. The gallery lets tests request
both policies. Review CSSOM positioning, pinning and resize behavior under
the deployment's actual browser and CSP. See the [CSP compatibility matrix](csp.md)
for the qualified policy, fixture-specific restrictions and safe fallbacks.

Treat Razor views, PHP providers and trusted slot markup as application code.
Escape ordinary data under context. Supply trusted release roots, executable
cache ownership, and immutable public assets before processing requests.
Keep uploaded/editor data outside view, cache and autoload roots. Apply a
separate approved sanitizer when an application accepts rich text. Never mark
editor data as `RenderedHtml`. Render JSON into HTML only with an
HTML-context-safe serializer or explicitly encoded attribute.
