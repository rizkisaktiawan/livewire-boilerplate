#!/usr/bin/env bash
#
# Rename the application for a new project.
#
# Usage:
#   scripts/rename-app.sh "Acme Portal" 'Acme\Portal'
#
# The first argument sets APP_NAME, the second is the root PHP namespace that
# replaces "App". Run it on a clean git tree so the change is easy to review
# and revert.

set -euo pipefail

if [[ $# -ne 2 ]]; then
    echo "Usage: $0 \"App Name\" 'Vendor\\Namespace'" >&2
    exit 1
fi

app_name="$1"
namespace="${2//\\\\/\\}"

if [[ "$namespace" != *\\* ]]; then
    echo "Namespace must contain a backslash, e.g. 'Acme\\Portal'." >&2
    exit 1
fi

root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$root"

sed_namespace="$(printf '%s' "$namespace" | sed 's/\\/\\\\/g')"
composer_name="$(printf '%s' "$namespace" | tr '\\' '/' | tr '[:upper:]' '[:lower:]')"

# APP_NAME in the environment files.
sed -i "s/^APP_NAME=.*/APP_NAME=\"${app_name}\"/" .env .env.example

# Composer package name.
php -r '
$path = "composer.json";
$data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
$data["name"] = $argv[1];
file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
' "$composer_name"

# PHP namespace: App\ -> Vendor\Namespace\ in code, tests and config.
while IFS= read -r file; do
    sed -i "s/App\\\\/${sed_namespace}\\\\/g" "$file"
done < <(grep -rl --include='*.php' --include='*.json' 'App\\' app database tests config bootstrap routes composer.json)

# Front-end package name.
for file in README.md package.json; do
    if [[ -f "$file" ]]; then
        sed -i "s#laravel/livewire-starter-kit#${composer_name}#g" "$file"
    fi
done

echo "Renamed to '${app_name}' (${namespace})."
echo "Next: composer dump-autoload && bun run build && php artisan test"
