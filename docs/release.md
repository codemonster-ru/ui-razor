# Release and compatibility policy

UI Razor follows independent SemVer. A release pins an upstream contract
commit and exact npm versions. Composer constraints for 2.0 remain PHP
`>=8.2`, Razor `^2.1`, and View `^2.1`. Annabel Framework `1.17.1`
is a separately tested consumer. The supported PHP versions must be confirmed
in the release evidence. The CMS production lock and hosting profile are
qualified independently from the library.

A candidate requires all pinned DOM fixtures, reviewed platform adaptations,
passing PHP and Composer dependency matrices, browser/runtime and accessibility
evidence, verified packaging and clean consumers. An existing upstream
dependency must be fixed and separately released if its published behavior
blocks the required profile. Publish the package only after release approval.
A planned six-month critical-fix window for 1.x begins at the 2.0 stable release.

## Candidate verification

```shell
npm ci
npm run contracts
npm run assets
npm run reference
composer check
npm run test:html
npm run test:browser
npm run test:behavior
npm run test:csp
npm run test:visual
python3 scripts/package-candidate.py .cache/artifacts/ui-razor-2.0.0-rc.1.zip
```

Build assets and the archive twice, compare hashes, and install the exact
archive through a local Composer package repository. Record the digest,
PHP/browser names and versions, empty or unavailable runs, and the
separate CMS integration outcome. Prefer a clean Composer dist consuming the
archive to a path package during qualification.

For a GitHub RC, verify that the Git export contains the same files as the
reproducible ZIP. Tag the qualified commit and use the prerelease flag. Verify
Packagist source and dist references against that commit, then test clean
registry installations before approving a stable release.
