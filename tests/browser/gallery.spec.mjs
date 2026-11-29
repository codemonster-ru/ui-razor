import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

test('gallery renders the entire catalog', async ({ page }) => {
  const response = await page.goto('/');
  expect(response?.ok()).toBe(true);
  await expect(page.locator('.gallery-index h2')).toHaveCount(60);
  await expect(page.locator('.gallery-index a')).toHaveCount(178);
});

test('gallery loads the pinned Avatar image from its own origin', async ({ page }) => {
  await page.goto('/?case=avatar%2Fimage&frame=1');
  const image = page.getByRole('img', { name: 'Ada King' });
  await expect(image).toBeVisible();
  const decoded = await image.evaluate(async (element) => {
    await element.decode();
    return [new URL(element.currentSrc).origin, element.naturalWidth, element.naturalHeight];
  });
  expect(decoded).toEqual([new URL(page.url()).origin, 96, 96]);
});

test('native and enhanced controls preserve successful form values, reset and server feedback', async ({ page }) => {
  await page.goto('/?demo=forms');
  const form = page.locator('form');
  const values = () => form.evaluate((element) => [...new FormData(element)]);
  await expect.poll(values).toEqual([
    ['choice', 'weekly'], ['date', '2026-08-13'], ['period[]', '2026-08-13'], ['period[]', '2026-08-20'],
    ['locked-date', '2026-08-13'],
  ]);
  await page.getByRole('combobox', { name: 'Frequency' }).click();
  await page.getByRole('option', { name: 'Daily' }).click();
  await expect(page.getByRole('combobox', { name: 'Frequency' })).toBeFocused();
  await expect.poll(values).toContainEqual(['choice', 'daily']);

  await page.getByRole('combobox', { name: 'Date', exact: true }).click();
  await expect(page.locator('#date-calendar')).toBeVisible();
  await page.keyboard.press('Escape');
  await expect(page.locator('#date-calendar')).toBeHidden();
  await expect(page.getByRole('combobox', { name: 'Date', exact: true })).toBeFocused();
  await page.locator('[data-cm-date-picker-clear]').first().click();
  await expect.poll(values).toContainEqual(['date', '']);

  await page.getByRole('button', { name: 'Reset', exact: true }).click();
  await expect.poll(values).toContainEqual(['date', '2026-08-13']);
  await expect.poll(values).toContainEqual(['choice', 'weekly']);
  await page.getByRole('button', { name: 'Clear selection' }).click();
  await expect.poll(values).toContainEqual(['choice', '']);
  await page.getByRole('button', { name: 'Save' }).click();
  await expect(page.getByText('Select a frequency.')).toBeVisible();
  await expect(page.getByRole('combobox', { name: 'Frequency' })).toHaveAttribute('aria-invalid', 'true');
  await expect(page.getByRole('combobox', { name: 'Frequency' })).toHaveAttribute('aria-describedby', 'choice-error');
});

test('no-JS fallback enforces native constraint validation and submits', async ({ browser }) => {
  const context = await browser.newContext({ javaScriptEnabled: false });
  const page = await context.newPage();
  try {
    await page.goto('http://127.0.0.1:8128/?demo=forms');
    await page.getByRole('link', { name: 'Use the native form' }).click();
    await expect(page.getByRole('combobox', { name: 'Frequency' })).toHaveAttribute('required', '');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page).toHaveURL(/demo=fallback/);
    await page.getByRole('combobox', { name: 'Frequency' }).selectOption('daily');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page).toHaveURL(/demo=forms/);
    await expect(page.getByRole('combobox', { name: 'Frequency' })).toContainText('Daily');
  } finally {
    await context.close();
  }
});

test('fallback stays discoverable if the runtime cannot be loaded', async ({ page }) => {
  await page.route('**/asset/js/runtime.mjs', (route) => route.abort());
  await page.goto('/?demo=forms');
  await expect(page.getByRole('link', { name: 'Use the native form' })).toBeVisible();
  await page.getByRole('link', { name: 'Use the native form' }).click();
  await expect(page.getByRole('combobox', { name: 'Frequency' })).toHaveAttribute('required', '');
});

test('disclosure uses the published runtime after insertion, removal and reinsertion', async ({ page }) => {
  await page.goto('/?case=accordion%2Fone-open&frame=1');
  const root = page.locator('#fixture');
  const buttons = root.getByRole('button');
  await expect(buttons.first()).toBeVisible();
  const clone = await root.evaluate((element) => element.innerHTML);
  await root.evaluate((element) => { element.replaceChildren(); });
  await expect(buttons).toHaveCount(0);
  await root.evaluate((element, html) => { element.innerHTML = html; }, clone);
  const button = buttons.first();
  const before = await button.getAttribute('aria-expanded');
  await button.click();
  await expect(button).toHaveAttribute('aria-expanded', before === 'true' ? 'false' : 'true');
});

test('modal handles initial focus, keyboard containment, Escape and return focus', async ({ page, browserName }) => {
  await page.goto('/?demo=compositions');
  const opener = page.getByRole('button', { name: 'Confirm update' });
  await opener.click();
  const dialog = page.getByRole('dialog', { name: 'Confirm update' });
  await expect(dialog).toBeVisible();
  await expect(dialog.locator(':focus')).toHaveCount(1);
  const visited = new Set();
  for (let step = 0; step < 5; step++) {
    const focus = await dialog.evaluate((element) => {
      const active = document.activeElement;
      if (active === document.body) return '';
      return element.contains(active) ? active.textContent.trim() || active.getAttribute('aria-label') : null;
    });
    expect(focus).not.toBeNull();
    if (focus) visited.add(focus);
    await page.keyboard.press(browserName === 'webkit' && process.platform === 'darwin' ? 'Alt+Tab' : 'Tab');
  }
  expect(visited).toContain('Confirm');
  expect(visited).toContain('Cancel');
  await page.keyboard.press('Escape');
  await expect(dialog).toBeHidden();
  await expect(opener).toBeFocused();
});

for (const [name, keys, controls] of [
  ['value', ['ArrowRight'], '#review-date-calendar'],
  ['month', ['ArrowRight'], '#billing-month-calendar'],
  ['year', ['ArrowRight'], '#license-year-calendar'],
  ['time', ['ArrowRight'], '#release-time-calendar'],
  ['range', ['ArrowRight'], '#release-window-calendar'],
  ['multiple', ['ArrowRight'], '#release-dates-calendar'],
]) {
  test('date-picker runtime renders and navigates ' + name, async ({ page }) => {
    await page.goto('/?case=date-picker%2F' + name + '&frame=1');
    const trigger = page.getByRole('combobox');
    await trigger.focus();
    if (name === 'value') {
      await expect(trigger).toHaveAttribute('aria-readonly', 'true');
      await expect(page.locator(controls)).toBeHidden();
      return;
    }
    await trigger.press('Enter');
    const popup = page.locator(controls);
    await expect(popup).toBeVisible();
    await expect(popup.locator('[data-cm-date-picker-value]').first()).toBeVisible();
    for (const key of keys) await page.keyboard.press(key);
    await expect(popup.locator(':focus')).toHaveCount(1);
    await page.keyboard.press('Escape');
    await expect(popup).toBeHidden();
    await expect(trigger).toBeFocused();
  });
}

test('data table sends sort, page and resize events on the owning table', async ({ page }) => {
  await page.goto('/?case=data-table%2Finteractive');
  const table = page.locator('[data-cm-controller="data-table"]');
  await table.evaluate((element) => {
    element.addEventListener('cm:data-table-sort-change', () => { element.dataset.testSort = 'yes'; });
    element.addEventListener('cm:data-table-page-change', () => { element.dataset.testPage = 'yes'; });
  });
  await page.getByRole('button', { name: 'Sort Name descending' }).click();
  await expect(table).toHaveAttribute('data-test-sort', 'yes');
  await page.getByRole('button', { name: 'Next page' }).click();
  await expect(table).toHaveAttribute('data-test-page', 'yes');

  await page.goto('/?case=data-table%2Fresizable');
  await table.evaluate((element) => {
    element.addEventListener('cm:data-table-column-resize-end', () => { element.dataset.testResize = 'yes'; });
  });
  const separator = page.getByRole('separator', { name: 'Resize Name column' });
  await separator.press('ArrowRight');
  await expect(table).toHaveAttribute('data-test-resize', 'yes');
});

test('strict script CSP and compatible style CSP load assets without policy violations', async ({ page }) => {
  await page.addInitScript(() => {
    window.violations = [];
    document.addEventListener('securitypolicyviolation', (event) => window.violations.push(event.effectiveDirective));
  });
  let response = await page.goto('/?case=button%2Fdefault&csp=strict');
  expect(response?.headers()['content-security-policy']).toContain("script-src 'self'");
  expect(response?.headers()['content-security-policy']).toContain("style-src-attr 'none'");
  await expect(page.locator('.cm-button')).toBeVisible();
  expect(await page.evaluate(() => window.violations)).toEqual([]);

  response = await page.goto('/?case=date-picker%2Ftime');
  expect(response?.headers()['content-security-policy']).toContain("style-src-attr 'unsafe-inline'");
  await page.getByRole('combobox').click();
  await expect(page.getByRole('dialog')).toBeVisible();
  expect(await page.evaluate(() => window.violations)).toEqual([]);
});

test('narrow light/dark/system layouts keep forms readable and pass scoped axe checks', async ({ page, browserName }) => {
  await page.setViewportSize({ width: 320, height: 740 });
  await page.emulateMedia({ reducedMotion: 'reduce' });
  for (const theme of ['light', 'dark', 'system']) {
    await page.goto('/?demo=fallback&theme=' + theme);
    await expect(page.getByRole('combobox', { name: 'Frequency' })).toBeVisible();
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(320);
  }
  const result = await new AxeBuilder({ page }).include('#fixture').withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa']).analyze();
  expect(result.violations.map(({ id }) => id), browserName).toEqual([]);
});

test('native form reflows with 200% text at 320 CSS pixels', async ({ page }) => {
  await page.setViewportSize({ width: 320, height: 740 });
  await page.goto('/?demo=fallback');
  await page.evaluate(() => { document.documentElement.style.fontSize = '200%'; });
  const form = page.locator('#fixture form');
  await expect(form.getByRole('combobox', { name: 'Frequency' })).toBeVisible();
  await expect(form.getByRole('button', { name: 'Save' })).toBeVisible();
  expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(320);
});

test('forced colors preserves a keyboard-operable native form', async ({ page, browserName }) => {
  await page.emulateMedia({ forcedColors: 'active' });
  await page.goto('/?demo=fallback');
  expect(await page.evaluate(() => matchMedia('(forced-colors: active)').matches)).toBe(true);
  const input = page.getByRole('combobox', { name: 'Frequency' });
  await input.focus();
  await expect(input).toBeFocused();
  await input.press(browserName === 'webkit' && process.platform === 'darwin' ? 'Alt+Tab' : 'Tab');
  await expect(page.getByRole('textbox', { name: 'Date', exact: true }).or(page.locator('input[type="date"]')).first()).toBeFocused();
});

test('framework claims disconnect the Vanilla controller on the same element', async ({ page }) => {
  await page.goto('/?case=accordion%2Fdefault&frame=1');
  const accordion = page.locator('[data-cm-controller="accordion"]');
  const button = accordion.getByRole('button').first();
  await button.click();
  await expect(button).toHaveAttribute('aria-expanded', 'true');
  await accordion.evaluate((element) => {
    element.setAttribute('data-cm-hydrated', '');
    element.dispatchEvent(new CustomEvent('cm:framework-claim'));
  });
  await button.click();
  await expect(button).toHaveAttribute('aria-expanded', 'true');
});


test('ThemeSwitch accepts null and writes only the named preference cookie', async ({ page, context }) => {
  await page.goto('/?demo=compositions');
  const theme = page.getByRole('group', { name: 'Theme' });
  await expect(theme.getByRole('radio', { name: 'System' })).toBeChecked();
  await theme.getByText('Dark', { exact: true }).click();
  await expect(theme.getByRole('radio', { name: 'Dark' })).toBeChecked();
  await expect(page.locator('html')).toHaveAttribute('data-cm-theme', 'dark');
  expect((await context.cookies()).map(({ name, value }) => ({ name, value }))).toEqual([
    { name: 'gallery-theme', value: 'dark' },
  ]);
});
