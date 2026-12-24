## InEngine module-skeleton / feature modules

Scaffold Modulus-compatible feature modules from this GitHub **template** (not a Packagist package). Generated packages are named `inengine/{feature}` and depend on `inengine/modulus`.

### Required shape

- Extend `InEngine\Modulus\ModuleServiceProvider`; implement `modulusPackageName()`.
- Discovery only via `extra.laravel.providers`.
- Spatie layouts: `config/`, `resources/dist` (UI), `database/migrations` (idempotent `Schema::hasTable`), `database/seeders/ModuleSeeder` with `requiresConfirmation(): true`.
- Capability stub: `src/Capabilities/ModuleCapabilityDescriptor.php` for future `modulus-inspect`.

### Install ≠ enable

- Host: Composer require → `Modulus::publish()` → `Modulus::enable()` → optional confirmed `Modulus::seed()`.
- Enable does not publish assets or seed.
- See `resources/ASSETS.md`, `resources/DEPENDENCIES.md`, `resources/INTEGRATION.md`.

### Dependencies

- Composer `require` is the hard graph (Modulus Step 7).
- Required Modulus modules must be enabled first; non-Modulus packages need only be installed and keep normal Laravel discovery / `vendor:publish`.
- Optional: `bootstrapNonModulusDependencies()` / `publishDependencyConfig()` / `publishDependencyDistAssets()` when this module must also ensure host config or `public/vendor` UI at enable time.

### Integration

- Listen to Modulus lifecycle events; dispatch domain events the Laravel way.
- Put interfaces in `src/Contracts/`, DTOs in `src/DataTransferObjects/`, domain events in `src/Events/`.
- Bind implementations in the provider when enabled. No custom plugin registry.

### Rewrite these Boost files for the new module

This guideline and the skill in `resources/boost/skills/modulus-feature-modules` come from the template and describe how to make a module. In a new module they must describe **that module**, for people who use it.

- Rewrite `resources/boost/guidelines/core.blade.php` (about 15 to 40 lines): what the module is for, which classes and methods to call, config keys and `.env` names, routes, components and commands, how to extend it, and what not to do.
- Rename the skill folder to the module, `resources/boost/skills/inengine-:package_slug`, use the same `name` in `SKILL.md`, and rewrite the text as a how-to with one to three short examples that work. The `description` says when to use the skill.
- Write only what is in the code, and change both files together with the code. Remove or name placeholders such as the empty Artisan command and the empty table.
- `core.blade.php` is rendered by Blade: double the `@` of a directive, put an `@` before double braces, or use a `verbatim` block. Do not write `livewire:` tags in it, because Livewire would start the component.

### AI hooks of the provider

Two methods of `InEngine\Modulus\ModuleServiceProvider` offer tools to AI assistants while the module is enabled. Both are optional, return an empty list by default and hold class names only.

- `modulusBoostTools()`: a list of classes that extend `Laravel\Mcp\Server\Tool`, for developers through Laravel Boost.
- `modulusAppTools()`: read-only looks at the running site for `inengine/ai-connector`, as `['people' => [PeopleTool::class, 'Numbers of people by role']]`. Answer with numbers instead of names of people, and never with secrets.
- Take what a tool needs in its constructor. Do not require `laravel/mcp` for this.

### Quality

- PHP `^8.5`, Laravel 12/13, Pint, Pest, PHPStan.
- Prefer PHPDoc over inline comments.
- Never name a feature module `inengine/modulus-*`.
