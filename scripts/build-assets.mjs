import { createHash } from 'node:crypto';
import { mkdirSync, mkdtempSync, readFileSync, readdirSync, renameSync, rmSync, statSync, writeFileSync } from 'node:fs';
import { dirname, extname, isAbsolute, join, relative, resolve, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { build } from 'esbuild';
import * as icons from '@codemonster-ru/ui-icons';

const root = fileURLToPath(new URL('../', import.meta.url));
const output = resolve(process.argv[2] ?? join(root, 'resources/assets'));
const readJson = (path) => JSON.parse(readFileSync(path, 'utf8'));
const cohort = readJson(join(root, 'contracts/cohort.json'));
const lock = readJson(join(root, 'package-lock.json'));
for (const [name, { version, integrity }] of Object.entries(cohort.packages)) {
  const entry = lock.packages['node_modules/' + name];
  const installed = readJson(join(root, 'node_modules', name, 'package.json'));
  if (!entry || entry.version !== version || entry.integrity !== integrity || installed.version !== version
      || new URL(entry.resolved).hostname !== 'registry.npmjs.org') {
    throw new Error('Registry cohort mismatch: ' + name);
  }
}

mkdirSync(dirname(output), { recursive: true });
const stage = mkdtempSync(join(dirname(output), '.assets-'));
const artifacts = new Map();

function write(path, bytes, packageName, exportName, mediaType) {
  if (artifacts.has(path)) return;
  mkdirSync(dirname(join(stage, path)), { recursive: true });
  writeFileSync(join(stage, path), bytes);
  artifacts.set(path, {
    path, mediaType, sha256: createHash('sha256').update(bytes).digest('hex'),
    source: { package: packageName, version: cohort.packages[packageName].version, export: exportName },
  });
}

const media = {
  '.css': 'text/css', '.woff2': 'font/woff2', '.json': 'application/json',
  '.txt': 'text/plain', '.mjs': 'text/javascript', '': 'text/plain',
};

function checkRelative(directory, file) {
  const name = relative(directory, file);
  if (!name || name === '..' || name.startsWith('..' + sep) || isAbsolute(name)) {
    throw new Error('Asset is outside its package distribution: ' + file);
  }
  return name.split(sep).join('/');
}

function stylesheet(name, entry, destination) {
  const dist = join(root, 'node_modules', name, 'dist');
  const visited = new Set();

  function copy(file, exportName) {
    const path = checkRelative(dist, file);
    if (visited.has(path)) return;
    visited.add(path);
    const bytes = readFileSync(file);
    const type = media[extname(path)];
    if (!type) throw new Error('Unexpected stylesheet dependency: ' + path);
    write(destination + '/' + path, bytes, name, exportName, type);
    if (type !== 'text/css') return;

    const css = bytes.toString('utf8');
    const imports = [...css.matchAll(/@import\s*(['"])([^'"]+)\1/g)];
    if (imports.length !== [...css.matchAll(/@import\b/g)].length) throw new Error('Unresolved CSS import: ' + path);
    const references = [
      ...imports.map((match) => match[2]),
      ...[...css.matchAll(/url\(\s*(['"]?)([^'"\s)]+)\1\s*\)/g)].map((match) => match[2]),
    ];
    for (const reference of references) {
      if (reference.startsWith('#')) continue;
      if (!reference.startsWith('./') && !reference.startsWith('../')) {
        throw new Error('Unpinned CSS reference: ' + reference);
      }
      copy(resolve(dirname(file), reference), './dist/' + checkRelative(dist, resolve(dirname(file), reference)));
    }
  }

  copy(fileURLToPath(import.meta.resolve(name + '/' + entry)), './' + entry);
  if (name.endsWith('/ui-css')) {
    const manifest = readJson(join(root, 'node_modules', name, 'package.json'));
    for (const key of Object.keys(manifest.exports).filter((key) => key.endsWith('.css')).sort()) {
      copy(fileURLToPath(import.meta.resolve(name + key.slice(1))), key);
    }
    copy(join(dist, 'fonts/OFL.txt'), './dist/fonts/OFL.txt');
  }
}

const elements = new Set(['circle', 'clipPath', 'defs', 'g', 'line', 'linearGradient', 'mask', 'path', 'polygon', 'polyline', 'rect', 'stop']);
const attributes = new Set('clip-path color cx cy d fill fill-opacity fill-rule gradientUnits height id mask maskUnits offset opacity points r rx stop-color stop-opacity stroke stroke-linecap stroke-linejoin stroke-opacity stroke-width style transform width x x1 x2 y y1 y2'.split(' '));
const geometryStyle = '--vf-icon-secondary-paint:var(--vf-icon-secondary-color, currentColor);--vf-icon-secondary-part-opacity:var(--vf-icon-secondary-opacity, 0.4);';

function verifyGeometry(body, viewBox) {
  if (!/^[-.\d]+ [-.\d]+ [\d.]+ [\d.]+$/.test(viewBox)) throw new Error('Invalid SVG viewBox.');
  let remainder = body;
  for (const match of body.matchAll(/<(\/?)([a-zA-Z]+)((?:\s+[a-zA-Z0-9-]+="[^"<>]*")*)\s*\/?>/g)) {
    if (!elements.has(match[2])) throw new Error('Unexpected SVG element: ' + match[2]);
    for (const [, name, value] of match[3].matchAll(/\s+([a-zA-Z0-9-]+)="([^"]*)"/g)) {
      if (!attributes.has(name) || (name === 'style' && value !== geometryStyle)
          || (value.includes('url(') && !/^url\(#[a-zA-Z0-9_-]+\)$/.test(value))) {
        throw new Error('Unexpected SVG attribute: ' + name);
      }
    }
    remainder = remainder.replace(match[0], '');
  }
  if (remainder.trim()) throw new Error('Unexpected SVG geometry content.');
}

try {
  stylesheet('@codemonster-ru/ui-tokens', 'tokens.css', 'css/tokens');
  stylesheet('@codemonster-ru/ui-css', 'styles.css', 'css/css');
  stylesheet('@codemonster-ru/ui-utilities', 'utilities.css', 'css/utilities');

  const iconPackage = '@codemonster-ru/ui-icons';
  const names = [...icons.cmIconNames].sort();
  for (const name of names) {
    if (!/^[a-zA-Z][a-zA-Z0-9]*$/.test(name)) throw new Error('Invalid icon name.');
    for (const { body, viewBox } of Object.values(icons[name])) verifyGeometry(body, viewBox);
    write('icons/' + name + '.json', JSON.stringify(icons[name]) + '\n', iconPackage, '.', 'application/json');
  }
  write('icons/index.json', JSON.stringify(names) + '\n', iconPackage, '.', 'application/json');
  const { iconCatalog } = await import('@codemonster-ru/ui-icons/catalog');
  const brands = Object.fromEntries(Object.entries(iconCatalog).filter(([, icon]) => icon.brand));
  write('licenses/icon-brands.json', JSON.stringify(brands, null, 2) + '\n', iconPackage, './catalog', 'application/json');

  for (const entry of ['runtime', 'runtime-forms']) {
    const result = await build({
      entryPoints: [join(root, 'scripts', entry + '.mjs')],
      absWorkingDir: root, platform: 'browser', format: 'esm', target: 'es2022',
      bundle: true, minify: true, write: false, legalComments: 'eof',
    });
    write('js/' + entry + '.mjs', result.outputFiles[0].contents, '@codemonster-ru/ui-runtime', '.', 'text/javascript');
  }

  for (const [name, pkg] of Object.entries(cohort.packages)) {
    if (pkg.role !== 'distribution') continue;
    const directory = join(root, 'node_modules', name);
    const license = readdirSync(directory).find((file) => /^LICENSE(?:\..+)?$/i.test(file) && statSync(join(directory, file)).isFile());
    if (!license) throw new Error('Missing license: ' + name);
    write('licenses/' + name.split('/')[1] + '.txt', readFileSync(join(directory, license)), name, './' + license, 'text/plain');
  }

  const files = Object.fromEntries([...artifacts].sort(([left], [right]) => left < right ? -1 : Number(left !== right)));
  writeFileSync(join(stage, 'manifest.json'), JSON.stringify({
    schemaVersion: 1, upstream: { repository: cohort.repository, commit: cohort.commit, packages: cohort.packages },
    artifacts: files,
  }, null, 2) + '\n');
  rmSync(output, { recursive: true, force: true });
  renameSync(stage, output);
  console.log('Built ' + artifacts.size + ' integrity-checked artifacts from the pinned registry cohort.');
} finally {
  rmSync(stage, { recursive: true, force: true });
}
