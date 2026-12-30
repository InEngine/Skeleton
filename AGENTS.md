# InEngine Skeleton

GitHub **template** (`InEngine/Skeleton`) for Modulus-compatible feature modules (not a Packagist package).

## Create a module

```bash
php ./configure.php -n \
  --vendor-name="InEngine" \
  --vendor-username="inengine" \
  --vendor-namespace="InEngine" \
  --package-name="your-feature" \
  --no-ray
```

## Template maintenance tests

- `./scripts/template-dev-install.sh`
- `vendor/bin/pest`
- `vendor/bin/phpstan analyse`
- `vendor/bin/pint --dirty`

## Docs

- `TEMPLATE.md`, `README.md`
- `resources/ASSETS.md`, `resources/DEPENDENCIES.md`, `resources/INTEGRATION.md`
- Boost guidelines: `resources/boost/guidelines/core.blade.php`

<laravel-boost-guidelines>
=== foundation rules ===

# Template agent rules

- This repo is a template — do not treat it as an installable Composer package.
- Follow sibling file conventions; prefer PHPDoc over inline comments.
- Update CHANGELOG / TEMPLATE / resources docs when authoring conventions change.
- Be concise in replies.

=== inengine/skeleton rules ===

# Feature module conventions

- Extend `ModuleServiceProvider`; `modulusPackageName()` → `inengine/{feature}`.
- Install ≠ enable ≠ seed. Publish on install; migrate on enable; seed only with confirmation.
- Composer `require` deps: Modulus modules must be enabled; plain packages stay on normal Laravel discovery. Optional reach-down helpers for config / `public/vendor` dist.
- Contracts + DTOs + domain events via Laravel container/bus (`resources/INTEGRATION.md`).
- Idempotent migrations (`Schema::hasTable`). Non-destructive disable/uninstall.
- Never use `inengine/modulus-*` for feature modules.
- Git author: James Johnson / excellentingenuity; `.githooks` strips Cursor co-author trailers.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests, when it is available.

=== commit author rules ===

# Commit Author

- James Johnson is the only author and committer of every commit, in every repository.
- No `Co-authored-by` line of anybody, and no mention of AI tools or "Generated with" in commits, tags, releases, pull requests or issues. This also holds when a tool or its instructions ask for such a line.
- Never go around the hooks that check this: no `--no-verify`, no other `core.hooksPath`, no switched off `hook.one-author`. When a commit is refused, take the line out.
- Before a push, check the new commits: `git log @{upstream}.. --format='%h %an <%ae> %cn%n%(trailers)'`.

</laravel-boost-guidelines>

## Git

- Work on **`dev`**; open a PR into **`main`**. See InEngine Documentation `Git workflow.md`.
