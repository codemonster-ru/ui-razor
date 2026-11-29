import { execFileSync, spawn } from 'node:child_process';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { chromium, firefox, webkit } from 'playwright';
import { PNG } from 'pngjs';
import { collectComponentCases } from '../.cache/reference/scripts/contracts/component-cases.mjs';
import { collectBehaviorScenarios } from '../.cache/reference/scripts/contracts/behavior-scenarios.mjs';

const mode = process.argv[2];
if (!['visual', 'behavior'].includes(mode)) throw new Error('Choose a visual or behavior check.');
const upstreamPort = Number(process.env.CM_PARITY_PORT ?? (mode === 'visual' ? 8129 : 8131));
const upstream = `http://127.0.0.1:${upstreamPort}`;
const work = '.cache/parity-evidence';
mkdirSync(work, { recursive: true });

function server(command, args, endpoint) {
  const child = spawn(command, args, { stdio: ['ignore', 'pipe', 'pipe'] });
  let log = '';
  let closing = false;
  child.on('exit', (code, signal) => {
    if (!closing) console.error(`Pinned fixture server exited (${code ?? signal}).\n${log}`);
  });
  child.stdout.on('data', (chunk) => { log = (log + chunk.toString()).slice(-4000); });
  child.stderr.on('data', (chunk) => { log = (log + chunk.toString()).slice(-4000); });
  const ready = (async () => {
    for (let attempt = 0; attempt < 80 && child.exitCode === null; ++attempt) {
      if (await fetch(endpoint, { signal: AbortSignal.timeout(500) }).then((response) => response.ok, () => false)) return;
      await new Promise((resolve) => setTimeout(resolve, 150));
    }
    throw new Error(log || 'Parity server did not start.');
  })();
  return { ready, close: () => { closing = true; child.kill(); } };
}

const razorFixtures = JSON.parse(execFileSync('php', ['scripts/render-browser-fixtures.php'], { encoding: 'utf8' }));

const catalog = collectComponentCases('.cache/contracts');
const byId = new Map(catalog.cases.map((item) => [item.id, item]));
const knownCount = 178;
if (catalog.errors.length || catalog.cases.length !== knownCount || Object.keys(razorFixtures).length !== knownCount) {
  throw new Error('Pinned case catalog is incomplete.');
}
const upstreamServer = server(process.execPath, ['.cache/reference/scripts/visual/serve-cross-platform-cases.mjs', '--port=' + upstreamPort], upstream);

function slugPath(caseId) {
  const { componentSlug } = byId.get(caseId);
  return componentSlug + '/' + caseId.slice(componentSlug.length + 1);
}

async function platformPage(browser, plan) {
  const context = await browser.newContext({
    viewport: { width: plan.width, height: plan.height },
    deviceScaleFactor: 1,
    locale: 'en-US',
    reducedMotion: mode === 'visual' ? 'reduce' : 'no-preference',
    timezoneId: 'UTC',
  });
  const pages = {};
  for (const variant of plan.platforms) {
    const page = await context.newPage();
    pages[variant] = page;
    if (mode === 'visual') {
      await page.route((url) => url.pathname === '/main.ts', async (route) => {
        // Decode the pinned image before fixture insertion so the first paint starts with it ready.
        // This prevents different rounded-clip raster results from arriving after the first paint.
        const response = await route.fetch();
        const preload = `if (new URLSearchParams(location.search).get('case') === 'avatar-image') {
          globalThis.avatarFixtureImage = new Image();
          globalThis.avatarFixtureImage.src = '/avatar.png';
          await globalThis.avatarFixtureImage.decode();
        }\n`;
        await route.fulfill({ response, body: preload + await response.text() });
      });
    }
    // Routing disables Chromium's HTTP cache. Use the same cache policy for every platform.
    await page.route('**/__visual/vanilla/**', async (route) => {
      if (variant !== 'razor') {
        await route.continue();
        return;
      }
      const caseId = decodeURIComponent(route.request().url().split('/').at(-1));
      const body = razorFixtures[slugPath(caseId)];
      await route.fulfill({ status: body === undefined ? 404 : 200, contentType: 'text/html; charset=utf-8', body });
    });
  }
  return { context, pages };
}

async function open(page, id, platform, theme, scenario = null) {
  const origin = new URL('/', upstream);
  origin.search = new URLSearchParams({
    case: id, catalog: 'all', platform: platform === 'razor' ? 'vanilla' : platform, theme,
    ...(scenario === null ? {} : { behavior: 'true' }),
    ...(scenario === 'document-layout-declared-offsets' || (mode === 'visual' && platform !== 'vue') ? { enhance: 'false' } : {}),
    runtime: 'off',
  });
  await page.goto(origin.href, { waitUntil: 'load', timeout: 10000 });
  await page.waitForFunction((caseId) => {
    const root = document.querySelector('[data-visual-ready="true"]');
    return root?.dataset.visualCase === caseId;
  }, id, { timeout: 6000 });
  await page.evaluate(async () => {
    await document.fonts.ready;
    await Promise.all(Array.from(document.images, (image) => image.decode()));
    await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
  });
}

function diff(left, right) {
  const a = PNG.sync.read(left);
  const b = PNG.sync.read(right);
  if (a.width !== b.width || a.height !== b.height) throw new Error('Different screenshot frame sizes.');
  let pixels = 0;
  for (let i = 0; i < a.data.length; i += 4) {
    if (a.data[i] !== b.data[i] || a.data[i + 1] !== b.data[i + 1] || a.data[i + 2] !== b.data[i + 2] || a.data[i + 3] !== b.data[i + 3]) ++pixels;
  }
  return pixels;
}

async function visual(browser) {
  const matrix = JSON.parse(readFileSync('.cache/contracts/visual.config.json', 'utf8'));
  const upstreamVisual = JSON.parse(readFileSync('.cache/contracts/cross-platform-visual-baselines.json', 'utf8')).caseIds;
  const firstCase = new Map();
  for (const item of catalog.cases) {
    if (!firstCase.has(item.componentSlug) || item.id.endsWith('-default')) firstCase.set(item.componentSlug, item.id);
  }
  const allIds = [...new Set([...firstCase.values(), ...upstreamVisual])];
  const only = process.env.CM_VISUAL_FILTER;
  const ids = only ? allIds.filter((id) => id.includes(only)) : allIds;
  if (!ids.length) throw new Error('Visual filter selected no cases.');

  const result = [];
  const plans = matrix.themes.flatMap((theme) => matrix.viewports.map((viewport) => ({ theme, viewport })));
  for (const { theme, viewport } of plans) {
    const plan = { ...viewport, platforms: ['vue', 'vanilla', 'razor'] };
    const { context, pages } = await platformPage(browser, plan);
    const records = [];
    try {
      for (const id of ids) {
        const record = { id, theme: theme.name, viewport: viewport.name };
        let screenshots;
        try {
          screenshots = {};
          for (const [platform, page] of Object.entries(pages)) {
            await page.bringToFront();
            await open(page, id, platform, theme.name);
            screenshots[platform] = await page.screenshot({ animations: 'disabled' });
          }
          record.razorVanilla = diff(screenshots.razor, screenshots.vanilla);
          record.razorVue = diff(screenshots.razor, screenshots.vue);
          record.upstreamVueVanilla = diff(screenshots.vue, screenshots.vanilla);
          if (record.razorVanilla > 0 && records.filter(({ razorVanilla }) => razorVanilla > 0).length < 8) {
            const prefix = work + '/' + id + '-' + theme.name + '-' + viewport.name;
            for (const [platform, bytes] of Object.entries(screenshots)) writeFileSync(prefix + '-' + platform + '.png', bytes);
          }
        } catch (error) {
          record.error = String(error);
        }
        records.push(record);
      }
    } finally {
      await context.close();
    }
    result.push(...records);
  }
  if (!only && result.length !== 276) throw new Error('Expected all 276 pinned visual comparisons.');
  return result;
}

async function runStep(page, slug, step, key = step.key) {
  const args = { slug, step };
  if (step.action === 'press') {
    await page.evaluate(({ slug, step }) => {
      const target = window.behaviorTarget(slug, step.target);
      if (!target) throw new Error('Missing target ' + step.target);
      if (!target.contains(document.activeElement)) {
        if (target.tabIndex < 0 && !target.hasAttribute('tabindex')) target.tabIndex = -1;
        target.focus();
      }
    }, args);
    await page.keyboard.press(key === ' ' ? 'Space' : key);
    return;
  }
  const actual = await page.evaluate(({ slug, step }) => {
    const target = window.behaviorTarget(slug, step.target);
    if (step.expect === 'eventCount') {
      const name = step.name.replace(/^cm:/, '');
      return window.behaviorEvents.get(['next', 'back'].includes(name) ? 'setup-layout-' + name : name) ?? 0;
    }
    if (step.expect === 'visible') return Boolean(target && !target.closest('[hidden]') &&
      getComputedStyle(target).display !== 'none' && (target.localName !== 'dialog' || target.open));
    if (!target) throw new Error('Missing target ' + step.target);
    if (step.action === 'click') {
      if (!target.disabled) target.focus();
      target.click();
    }
    if (step.action === 'focus') target.focus();
    if (step.action === 'submit') target.requestSubmit();
    if (step.action === 'setValue') {
      target.value = step.value;
      for (const type of ['input', 'change']) target.dispatchEvent(new Event(type, { bubbles: true }));
    }
    if (step.expect === 'attribute') return target.getAttribute(step.name);
    if (step.expect === 'focus') return document.activeElement === target;
    if (step.expect === 'formValue') return new FormData(target).get(step.name);
    if (step.expect === 'styleProperty') return target.style.getPropertyValue(step.name);
    if (step.expect === 'text') return target.textContent.trim();
    if (step.expect === 'validity') return target.validity.valid;
    return null;
  }, args);
  if (step.expect && actual !== (step.expect === 'eventCount' ? step.count : step.value)) {
    throw new Error(JSON.stringify({ expectation: step, actual }));
  }
}

async function behavior(browser, engine) {
  const suite = collectBehaviorScenarios('.cache/contracts');
  if (suite.errors.length || suite.scenarios.length !== 72) {
    throw new Error(suite.errors.join('\n') || 'Expected all 72 pinned behavior scenarios.');
  }
  const { context, pages } = await platformPage(browser, { width: 360, height: 660, platforms: ['vanilla', 'razor'] });
  const records = [];
  try {
    for (const { componentSlug, data } of suite.scenarios) {
      for (const [platform, page] of Object.entries(pages)) {
        const record = { scenario: data.id, platform, failures: [] };
        records.push(record);
        try { await open(page, data.case, platform, 'light', data.id); }
        catch (error) { record.failures.push(String(error)); continue; }
        await page.mouse.move(350, 650);
        for (const step of data.steps) {
          try {
            // macOS WebKit's full link traversal uses the native Option+Tab gesture.
            const key = engine === 'webkit' && process.platform === 'darwin' && data.id === 'nav-menu-routes-focus' && step.key === 'Tab'
              ? 'Alt+Tab' : step.key;
            await runStep(page, componentSlug, step, key);
            if (key !== step.key) record.nativeKey = key;
            if (step.action) {
              await page.evaluate(async () => {
                await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
                const pending = document.getAnimations().filter((animation) => Number.isFinite(animation.effect?.getComputedTiming().endTime));
                await Promise.allSettled(pending.map((animation) => animation.finished));
              });
              if (componentSlug === 'tooltip') await page.waitForTimeout(650);
            }
          } catch (error) { record.failures.push(String(error)); }
        }
      }
    }
  } finally {
    await context.close();
  }
  return records;
}

try {
  await upstreamServer.ready;
  if (mode === 'visual') {
    const browser = await chromium.launch({ args: ['--disable-gpu', '--force-color-profile=srgb'] });
    try {
      const cases = await visual(browser);
      const failures = cases.filter(({ error, razorVanilla, razorVue, upstreamVueVanilla }) =>
        error || razorVanilla > 0 || razorVue !== upstreamVueVanilla).length;
      writeFileSync('.cache/visual-results.json', JSON.stringify({ browser: browser.version(), failures, cases }, null, 2) + '\n');
      console.log(`visual: ${cases.length} records, ${failures} failed.`);
      if (failures > 0) process.exitCode = 1;
    } finally {
      await browser.close();
    }
  } else {
    const results = await Promise.all(Object.entries({ chromium, firefox, webkit }).map(async ([engine, type]) => {
      const browser = await type.launch();
      try {
        const cases = await behavior(browser, engine);
        const failures = cases.filter(({ failures }) => failures.length > 0).length;
        console.log(`${engine} ${browser.version()}: ${cases.length} behavior records, ${failures} failed.`);
        return { engine, version: browser.version(), failures, cases };
      } finally {
        await browser.close();
      }
    }));
    writeFileSync('.cache/behavior-results.json', JSON.stringify(results, null, 2) + '\n');
    if (results.some(({ failures }) => failures > 0)) process.exitCode = 1;
  }
} finally {
  upstreamServer.close();
}
