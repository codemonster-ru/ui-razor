# Contributing

For changes to component markup or behavior, discuss the shared contract in
[CodeMonster UI](https://github.com/codemonster-ru/ui). Include the Razor package
version, a pinned case, and a reproducible example.
Follow the [CodeMonster commit style](https://github.com/codemonster-ru/.github/blob/main/COMMIT_STYLE.md).

```shell
npm ci
npm run contracts
composer install
composer check
npm run test:html
npm run assets
npm run reference
npx playwright install chromium firefox webkit
npm run test:browser
```

The parity suite consumes the published source revision specified in
`contracts/cohort.json` and fails when fixtures are unavailable. The development
gallery renders the same cases. Use isolated Composer consumer installs for
package qualification. See [the release policy](docs/release.md).

Report suspected vulnerabilities through the [security policy](SECURITY.md).
