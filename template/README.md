# [[ .ComposerName ]]

[[ .PackageDescription ]]

## Installation

You can install the package via composer:

```bash
composer require [[ .ComposerName ]]
```

### Publish the config file

Run the following command to publish the config file:

```bash
php artisan vendor:publish --tag="[[ .ShortName ]]-config"
```

## Local development

### Requirements

- [Docker](https://www.docker.com/products/docker-desktop) (macOS users should prefer
  [OrbStack](https://orbstack.dev/download))
- [Task](https://taskfile.dev/installation/)
- [gh](https://cli.github.com), logged in, with the [actions-lock](https://github.com/github/gh-actions-lock) extension
  (`gh extension install github/gh-actions-lock`), only for `task actions:lock`

Everything runs in Docker through [Task](https://taskfile.dev/). Run `task --list` for all tasks. To get started:

- `task composer:install` — install the Composer dependencies
- `task checkall` — run all checks: lint, code style, static analysis, tests and the markdown style
- `task composer:script:test` — run the PHPUnit tests (any Composer script works, e.g. `composer:script:fixstyle`)
- `task shell` — open a bash shell in the PHP container
- `task tinker` — start a Tinker shell in the Testbench application
- `task down` — remove the containers and volumes
- `task actions:lock` — write `.github/workflows/actions.lock`; runs on the host, with your `gh` login

### GitHub Actions

The workflows name full versions of actions, and `.github/workflows/actions.lock` holds their commits, which are what
GitHub runs. After changing a `uses:` in a workflow or in `.github/actions`, run `task actions:lock` and commit the
lockfile with it: a workflow that doesn't match the lockfile doesn't start, and the `Actions lockfile` job fails.
Dependabot updates both, in one pull request for all actions.

Workflows call the actions in `.github/actions` as `$/.github/actions/…`, because the lockfile can't cover `./`. The
lockfile task doesn't change the versions in `.github/actions`, so write full versions there yourself.
[[- if eq .ComposerLicense "MIT" ]]

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
[[- end ]]
