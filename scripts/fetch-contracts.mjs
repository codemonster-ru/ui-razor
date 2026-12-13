import { execFileSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, readFileSync, renameSync, rmSync, symlinkSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));
const config = JSON.parse(readFileSync(join(root, 'contracts/cohort.json'), 'utf8'));
const cache = join(root, '.cache');
mkdirSync(cache, { recursive: true });
const stage = mkdtempSync(join(cache, 'ui-contracts-'));
const git = (...args) => execFileSync('git', args, { encoding: 'utf8' }).trim();

try {
  let source = process.env.CM_UI_SOURCE;
  if (!source) {
    source = join(stage, 'source');
    git('init', '--quiet', source);
    git('-C', source, 'fetch', '--quiet', '--depth=1', config.repository, config.commit);
    if (git('-C', source, 'rev-parse', 'FETCH_HEAD') !== config.commit) throw new Error('Incorrect upstream revision.');
  }

  if (git('-C', source, 'rev-parse', config.commit + '^{commit}') !== config.commit) {
    throw new Error('Pinned UI contract source is unavailable.');
  }

  const needed = [
    'contracts',
    'scripts/contracts/component-cases.mjs',
    'scripts/contracts/significant-dom.mjs',
    'scripts/contracts/behavior-scenarios.mjs',
    'scripts/visual/serve-cross-platform-cases.mjs',
    'scripts/visual/cross-platform-fixture',
    'examples/vanilla/avatar.png',
    'examples/vanilla/runtime.mjs',
  ];
  const archive = execFileSync('git', ['-C', source, 'archive', config.commit, ...needed], { maxBuffer: 16 * 1024 * 1024 });
  execFileSync('tar', ['-xf', '-', '-C', stage], { input: archive });
  writeFileSync(join(stage, 'contracts', '.source-commit'), config.commit + '\n');
  const destination = join(cache, 'contracts');
  rmSync(destination, { recursive: true, force: true });
  renameSync(join(stage, 'contracts'), destination);
  const reference = join(cache, 'reference');
  rmSync(reference, { recursive: true, force: true });
  mkdirSync(reference);
  for (const directory of ['scripts', 'examples']) renameSync(join(stage, directory), join(reference, directory));
  symlinkSync('../contracts', join(reference, 'contracts'), 'dir');
  console.log('Prepared verified contract source ' + config.commit + '.');
} finally {
  rmSync(stage, { recursive: true, force: true });
}
