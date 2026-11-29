#!/usr/bin/env bash
set -euo pipefail

package_path=$(python3 -c 'import pathlib,sys; print(pathlib.Path(sys.argv[1]).resolve().as_uri())' "${1:?Specify a candidate ZIP}")
repo_root=$(cd "$(dirname "$0")/.." && pwd)
work=$(mktemp -d "${TMPDIR:-/tmp}/ui-razor-consumers.XXXXXX")
printf 'Consumer evidence directory %s\n' "$work"

for profile in standalone framework; do
  mkdir "$work/$profile"
  python3 - "$package_path" "$profile" "$work/$profile/composer.json" <<'PY'
import json, sys
from urllib.parse import unquote, urlparse
from zipfile import ZipFile
package_url, profile, target = sys.argv[1:]
with ZipFile(unquote(urlparse(package_url).path)) as archive:
    manifest = json.loads(archive.read('ui-razor/composer.json'))
package = {key: manifest[key] for key in ('name', 'type', 'require', 'autoload')}
package.update(version='2.0.0-rc.1', dist={'url': package_url, 'type': 'zip'})
requires = {'codemonster-ru/ui-razor': '2.0.0-rc.1', 'codemonster-ru/razor': '2.1.0'}
if profile == 'framework':
    requires['codemonster-ru/annabel'] = '1.17.1'
with open(target, 'w') as out:
    json.dump({'require': requires, 'repositories': [{'type': 'package', 'package': package}]}, out)
PY
  composer install --working-dir="$work/$profile" --no-dev --no-scripts --no-interaction --no-progress --prefer-dist > "$work/$profile-install.log" 2>&1 || {
    cat "$work/$profile-install.log"
    exit 1
  }
  php "$repo_root/tests/consumers/render.php" "$work/$profile" "$profile"
done
