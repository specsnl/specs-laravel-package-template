# specs-laravel-package-template

A [Specs](https://github.com/specsnl/specs-cli) template for PHP Laravel packages.

## Install/Usage instructions

**Requirements:**

- [Specs CLI](https://github.com/specsnl/specs-cli)
- [Task](https://taskfile.dev) and [gh](https://cli.github.com), logged in, with the
  [actions-lock](https://github.com/github/gh-actions-lock) extension (`gh extension install github/gh-actions-lock`),
  for the post-use hook that writes `.github/workflows/actions.lock`. Without them the hook only warns; run
  `task actions:lock` in the project later, because its CI fails without the lockfile

Download the template and store it locally:

```bash
specs template download specsnl/specs-laravel-package-template laravel-package
```

Or use it directly without downloading:

```bash
specs use specsnl/specs-laravel-package-template <dir-name>
```

Then install the dependencies and fix the code style in the new package. The order of the imports depends on the names
you chose, so without the second command `task checkall` and the CI can fail:

```bash
task composer:install
task composer:script:fixstyle
```

## Variables

| Variable             | Default                                  | Used for                                                      |
|----------------------|------------------------------------------|---------------------------------------------------------------|
| `Vendor`             | `specsnl`                                | The Composer vendor and the root namespace                    |
| `PackageName`        | `laravel-acme`                           | The Composer package name; without `laravel-` the class names |
| `PackageDescription` | `The <PackageName> package for Laravel.` | The `composer.json` description and the README                |
| `Author`             | `Specs`                                  | The `composer.json` author and the MIT license                |
| `AddAssertLib`       | `false`                                  | Adds `webmozart/assert` and its PHPStan extension             |
| `AddSnapshotLib`     | `false`                                  | Adds `spatie/phpunit-snapshot-assertions`                     |
| `PhpVersion`         | `8.5` (or `8.4`, `8.3`)                  | The minimum PHP version and the `specsnl/php` builder image   |
| `ComposerLicense`    | `MIT` (or `proprietary`)                 | The license; only MIT packages get a `LICENSE` file           |
| `RepoName`           | `<Vendor>/<PackageName>`                 | The `source` of the rulesets in `.github/rulesets/`           |
| `IssueTracker`       | `github` (or `linear`)                   | The PR title scope: `#123` or `<IssuePrefix>-123`             |
| `IssuePrefix`        | `ACME`                                   | The Linear team key, when `IssueTracker` is `linear`          |

With the default `laravel-acme` the package is `specsnl/laravel-acme` with the namespace `Specsnl\Acme`, the service
provider `AcmeServiceProvider` and the config file `config/acme.php`.

The image versions are pinned once, under `computed` in `project.yml`. Dependabot keeps them up to date in the
generated project.

## Overview task commands

An overview of all Task commands:

```bash
$ task --list

task: Available tasks for this project:
* cleanup:                Cleanup of almost all git gitignored files and untracked files
* test:                   Test the specs template
* update:                 Update the specs template
* validate:               Validate the specs template
* cleanup:dry-run:        Display all files that are either ignored or untracked
* test:cleanup:           Cleanup specs template test files
* test:interactive:       Test the specs template interactively
```

Pass variables to `task test` after `--`, e.g. `task test -- --arg AddSnapshotLib=true`.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
