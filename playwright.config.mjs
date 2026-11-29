import { defineConfig } from '@playwright/test';

const port = 8128;

export default defineConfig({
  testDir: 'tests/browser',
  fullyParallel: true,
  workers: 3,
  retries: 0,
  reporter: [['list'], ['json', { outputFile: '.cache/browser-results.json' }]],
  use: { baseURL: 'http://127.0.0.1:' + port },
  webServer: {
    command: 'php -S 127.0.0.1:' + port + ' -t examples/gallery/public examples/gallery/public/index.php',
    url: 'http://127.0.0.1:' + port,
    reuseExistingServer: false,
  },
  projects: ['chromium', 'firefox', 'webkit'].map((browserName) => ({ name: browserName, use: { browserName } })),
});
