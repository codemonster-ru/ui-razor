import { readFileSync, readdirSync, writeFileSync } from 'node:fs';

const cohort = JSON.parse(readFileSync('contracts/cohort.json', 'utf8'));
const path = '.cache/contracts';
const source = 'https://github.com/codemonster-ru/ui/tree/' + cohort.commit + '/contracts';
const notes = JSON.parse(readFileSync('contracts/platform-notes.json', 'utf8'));

if (readFileSync(path + '/.source-commit', 'utf8').trim() !== cohort.commit) {
  throw new Error('Fetch the pinned contracts with npm run contracts.');
}

const manifests = readdirSync(path, { withFileTypes: true })
  .filter((entry) => entry.isDirectory() && entry.name !== 'schema')
  .map(({ name }) => [name, JSON.parse(readFileSync(path + '/' + name + '/manifest.json', 'utf8'))]);
if (manifests.length !== cohort.componentCount) throw new Error('Incomplete component catalog.');

const field = (value) => value == null ? '—' : String(value).replaceAll('|', '&#124;').replaceAll('\n', ' ');
const format = (value) => '\x60' + JSON.stringify(value) + '\x60';
const code = (value) => '\x60' + value + '\x60';
const kebab = (name) => name.replace(/(?<!^)[A-Z]/g, (letter) => '-' + letter.toLowerCase());
const lines = [
  '# Component reference', '',
  'Generated from the pinned CodeMonster UI component manifests. This guide shows the portable contract and the Razor adaptations. The referenced case inputs are runnable in the PHP gallery. See [installation and bootstrap](../README.md) and [platform adaptations](platform.md).',
  '',
  'Event names in this reference describe the manifest semantics. Razor hosts receive the browser events from the published Vanilla controllers, as shown by the [platform runtime contract](platform.md#vanilla-runtime) and the upstream behavior scenarios.',
  '',
];

for (const [slug, manifest] of manifests) {
  const cases = readdirSync(path + '/' + slug + '/cases').filter((name) => name.endsWith('.case.json'));
  const name = cases.includes('default.case.json') ? 'default.case.json' : cases[0];
  const caseId = name.replace('.case.json', '');
  const input = JSON.parse(readFileSync(path + '/' + slug + '/cases/' + name, 'utf8'));
  const note = notes[slug];
  const tag = 'cm-' + slug;
  const attrs = Object.keys({ ...input.props, ...input.attributes }).map((key) => ':' + kebab(key) + '="$example[\'' + key + '\']"');
  const title = manifest.description || manifest.name + ' anatomy and states.';
  const props = Object.entries(manifest.props ?? {});
  lines.push('## ' + manifest.name, '', title, '',
    'Tag ' + code('<' + tag + '>') + '. Runtime ' + (note?.runtime ? code(note.runtime) : 'none for this component') + '.',
    '',
    '**Without JavaScript.** ' + (note?.noJs ?? 'The complete server-rendered baseline is available with HTML and CSS. Native controls retain their browser behavior.'),
    '',
    '**Accessibility.** ' + (note?.accessibility ?? 'Preserve semantic elements, document order, visible focus, and meaningful labels for authored content. Supply names for repeated landmarks where applicable.'),
    '',
    ...note?.api ? ['**Razor adaptation.** ' + note.api, ''] : [],
    '[Canonical contract and cases](' + source + '/' + slug + ') · [example input](' + source + '/' + slug + '/cases/' + name + ') · [open in the local gallery](http://127.0.0.1:8128/?case=' + slug + '%2F' + caseId + ')',
    '',
    'Bind the example input values from the linked case as `$example`. Provide slot content in the indicated regions. The gallery renders the same inputs through Razor Engine.',
    '',
    '```html',
  );
  const invocation = '<' + tag + (attrs.length ? ' ' + attrs.join(' ') : '');
  const slots = Object.keys(input.slots ?? {});
  if (slots.length) {
    lines.push(invocation + '>');
    for (const name of slots) {
      lines.push(name === 'default' ? '  <!-- Authored content -->' : '  <razor-slot name="' + name + '"><!-- Authored content --></razor-slot>');
    }
    lines.push('</' + tag + '>');
  } else {
    lines.push(invocation + ' />');
  }
  lines.push('```', '');
  if (props.length) {
    lines.push('| Razor prop | Type | Required | Default | Values | Purpose |', '| --- | --- | --- | --- | --- | --- |');
    for (const [name, prop] of props) {
      lines.push('| ' + [code(kebab(name)), field(prop.type), prop.required ? 'Yes' : 'No', prop.default === undefined ? '—' : format(prop.default), (prop.values ?? []).map(format).join(', ') || '—', field(prop.description)].join(' | ') + ' |');
    }
    lines.push('');
  }
  for (const type of ['slots', 'events']) {
    const values = Object.entries(manifest[type] ?? {});
    if (values.length) {
      lines.push('**' + type[0].toUpperCase() + type.slice(1) + '**', '');
      for (const [key, detail] of values) {
        const vueOnly = slug === 'command-palette' && type === 'slots' && ['item', 'results'].includes(key);
        const status = vueOnly ? ' (Vue only)' : (detail.required ? ' (required)' : '');
        lines.push('- ' + code(key) + status + (detail.description ? ' — ' + field(detail.description) : ''));
      }
      lines.push('');
    }
  }
  const states = (manifest.states ?? []).map(code).join(', ') || 'default';
  lines.push('**States.** ' + states + '.', '',
    '**Attributes.** Legal HTML attributes are forwarded to the semantic root. Form controls use their native focus target. Component-owned state and relationships take precedence. See the canonical anatomy and [forwarding rules](platform.md).',
    '',
  );
}
writeFileSync('docs/components.md', lines.join('\n').trimEnd() + '\n');
