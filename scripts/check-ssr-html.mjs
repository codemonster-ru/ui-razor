import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';

import { collectComponentCases } from '../.cache/reference/scripts/contracts/component-cases.mjs';
import { compareSignificantDom } from '../.cache/reference/scripts/contracts/significant-dom.mjs';

const valid = '<button id="check" disabled data-mode="test">Check</button>';
assert.throws(
  () => compareSignificantDom(valid, valid.replace('" disabled', '"disabled')),
  { name: 'SyntaxError', message: /missing-whitespace-between-attributes/u },
);
const merged = compareSignificantDom(valid, valid.replace('disabled data-mode', 'disableddata-mode'));
assert.equal(merged.equal, false, 'A merged boolean and data attribute must fail DOM comparison.');

const cohort = JSON.parse(readFileSync('contracts/cohort.json', 'utf8'));
const { cases, errors } = collectComponentCases('.cache/contracts');
assert.deepEqual(errors, []);
assert.equal(cases.length, cohort.htmlCaseCount, 'Incomplete canonical fixture catalog.');
const rendered = JSON.parse(execFileSync('php', ['scripts/render-browser-fixtures.php'], { encoding: 'utf8' }));
assert.deepEqual(
  Object.keys(rendered).sort(),
  cases.map(({ componentSlug, basename }) => componentSlug + '/' + basename).sort(),
  'Rendered fixture coverage must match the pinned catalog.',
);

const failures = [];
for (const { componentSlug, basename, canonicalHtml } of cases) {
  const key = componentSlug + '/' + basename;
  try {
    const { difference } = compareSignificantDom(canonicalHtml, rendered[key]);
    if (difference !== null) failures.push(key + ' — ' + difference);
  } catch (error) {
    failures.push(key + ' — ' + error.message);
  }
}
console.log('Strict SSR HTML and significant DOM — ' + (cases.length - failures.length) + '/' + cases.length + ' cases passed.');
if (failures.length) {
  console.error(failures.join('\n'));
  process.exitCode = 1;
}
