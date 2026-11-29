import { spawn } from 'node:child_process';
import { readFileSync, writeFileSync } from 'node:fs';
import { chromium, firefox, webkit } from 'playwright';
import { collectComponentCases } from '../.cache/reference/scripts/contracts/component-cases.mjs';

const port = Number(process.env.CM_CSP_PORT ?? 8134);
const origin = `http://127.0.0.1:${port}`;
const cohort = JSON.parse(readFileSync('contracts/cohort.json', 'utf8'));
const strictStyleCases = new Set(JSON.parse(readFileSync('contracts/csp-strict-cases.json', 'utf8')));
const { cases, errors } = collectComponentCases('.cache/contracts');
if (errors.length || cases.length !== cohort.htmlCaseCount ||
    readFileSync('.cache/contracts/.source-commit', 'utf8').trim() !== cohort.commit) {
  throw new Error('Fetch the complete pinned contract cohort with npm run contracts.');
}
const server = spawn('php', ['-S', '127.0.0.1:' + port, '-t', 'examples/gallery/public', 'examples/gallery/public/index.php'], { stdio: 'ignore' });
const probes = {
  'select-default': ['[role="combobox"]', '[role="listbox"]'],
  'date-picker-default': ['[role="combobox"]', '[role="dialog"]'],
  'popover-default': ['.cm-popover__trigger', '.cm-popover__panel'],
  'dropdown-default': ['.cm-dropdown__trigger', '[role="menu"]'],
};

async function scan(type, engine) {
  const browser = await type.launch();
  try {
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 390, height: 844 } });
    await context.addInitScript(() => {
      window.uiCspViolations = [];
      document.addEventListener('securitypolicyviolation', ({ effectiveDirective, blockedURI }) => {
        window.uiCspViolations.push({ effectiveDirective, blockedURI });
      });
    });
    const page = await context.newPage();
    const records = [];
    for (const { id, componentSlug } of cases) {
      const selected = componentSlug + '/' + id.slice(componentSlug.length + 1);
      for (const policy of ['compatible', 'strict']) {
        const url = origin + '/?' + new URLSearchParams({ case: selected, frame: '1', csp: policy });
        const faults = [];
        const record = { id, component: componentSlug, policy, faults };
        records.push(record);
        const response = await page.goto(url, { waitUntil: 'load' });
        const header = response?.headers()['content-security-policy'] ?? '';
        if (!response?.ok() || !header.includes("script-src 'self';") || !header.includes("style-src 'self';") || !header.includes("img-src 'self' data:;") ||
            !header.includes(policy === 'strict' ? "style-src-attr 'none';" : "style-src-attr 'unsafe-inline';") ||
            header.includes("'unsafe-eval'")) faults.push('Unexpected response or Content-Security-Policy.');
        try {
          if (Object.hasOwn(probes, id)) {
            const [trigger, panel] = probes[id];
            await page.locator(trigger).first().click({ timeout: 2000 });
            const popup = page.locator(panel).first();
            await popup.waitFor({ state: 'visible', timeout: 2000 });
            record.position = await popup.evaluate((element) => {
              const style = getComputedStyle(element);
              return { inline: element.getAttribute('style'), left: style.left, top: style.top, position: style.position };
            });
          }
          if (id === 'data-table-resizable') {
            const handle = page.getByRole('separator', { name: 'Resize Name column' });
            const before = await handle.getAttribute('aria-valuenow');
            await handle.press('ArrowRight', { timeout: 2000 });
            const after = await handle.getAttribute('aria-valuenow');
            record.resize = { before, after };
            if (before === after) faults.push('Resize did not update the separator value.');
          }
        } catch (err) {
          faults.push(String(err));
        }
        Object.assign(record, await page.evaluate(async () => {
          await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
          const root = document.querySelector('#fixture');
          const inline = Array.from(root.querySelectorAll('[style]'), (element) => ({
            target: element.id || element.getAttribute('class') || element.tagName,
            raw: element.getAttribute('style'),
            applied: element.style.cssText,
          }));
          const unsafeMarkup = Array.from(root.querySelectorAll('*')).flatMap((element) =>
            [...element.attributes].map(({ name }) => name).filter((name) => /^on/i.test(name) || name === 'srcdoc'));
          const external = performance.getEntriesByType('resource').map(({ name }) => name).filter((url) => !url.startsWith(location.origin + '/'));
          return { inline, unsafeMarkup, external, violations: window.uiCspViolations };
        }));
        record.embedded = record.external.filter((url) => componentSlug === 'accordion' && url.startsWith('data:image/svg+xml,'));
        record.external = record.external.filter((url) => !record.embedded.includes(url));
        if (record.unsafeMarkup.length || record.external.length) faults.push('Executable attributes or an off-origin request.');
        if (policy === 'strict' && Boolean(record.violations.length) !== strictStyleCases.has(id)) {
          faults.push('Strict style profile differs from the documented contract matrix.');
        }
        if (record.violations.some(({ effectiveDirective }) =>
          policy !== 'strict' || !['style-src-attr', 'style-src'].includes(effectiveDirective))) {
          faults.push('Unexpected CSP violation.');
        }
      }
    }
    const failures = records.filter(({ faults }) => faults.length).length;
    console.log(`${engine} ${browser.version()}: ${records.length} CSP observations, ${failures} unexpected outcomes.`);
    return { engine, version: browser.version(), failures, records };
  } finally {
    await browser.close();
  }
}

try {
  let ready = false;
  for (let attempt = 0; attempt < 40 && !ready && server.exitCode === null; ++attempt) {
    ready = await fetch(origin, { signal: AbortSignal.timeout(500) }).then((response) => response.ok, () => false);
    if (!ready) await new Promise((resolve) => setTimeout(resolve, 150));
  }
  if (!ready) throw new Error('CSP gallery did not start.');
  const result = [];
  for (const [engine, type] of Object.entries({ chromium, firefox, webkit })) {
    result.push(await scan(type, engine));
  }
  writeFileSync('.cache/csp-results.json', JSON.stringify(result, null, 2) + '\n');
  if (result.some(({ failures }) => failures > 0)) process.exitCode = 1;
} finally {
  server.kill();
}
