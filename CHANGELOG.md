# Changelog

All notable changes to this project will be documented in this file.

## v2.1.5 - 2026-12-29

### What's Changed

- Performance: the package no longer builds Laravel's scheduler on every request. Its commands are registered only when the scheduler is used, and the frequencies in `satis.schedule` are unchanged.

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/v2.1.4...v2.1.5

## v2.1.4 - 2026-10-28

- The model resolver error now says "must extend" when the token model is not a `Token` subclass, and keeps "must implement" for interface contracts.

## v2.1.3 - 2026-10-28

- Tests load package migrations with jeffersongoncalves/pest-plugin-database-migrations instead of copying stubs by hand.
- The configured token model must now extend `JeffersonGoncalves\LaravelSatis\Models\Token`. A model that only implemented `TokenContract` crashed with a TypeError when a GitHub webhook dispatched `SyncTokenPackages`; it is now rejected when resolved.

## v2.1.2 - 2026-05-23

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/v2.1.1...v2.1.2

## v2.1.1 - 2026-05-23

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/v2.1.0...v2.1.1

## v2.1.0 - 2026-05-23

### What's Changed

* build(deps): bump ramsey/composer-install from 3 to 4 by @dependabot\[bot\] in https://github.com/jeffersongoncalves/laravel-satis/pull/4
* build(deps): bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot\[bot\] in https://github.com/jeffersongoncalves/laravel-satis/pull/5

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/v2.0.1...v2.1.0

## v2.0.1 - 2026-03-13

### Documentation

- Updated Laravel Boost guidelines and skill files for v2.0.0 changes
- Updated README with Credential model usage and upgrade guide from v1.x

## v2.0.0 - 2026-03-13

### Breaking Changes

- **Credential model**: Credentials (url, email, password) extracted from `Package` to new dedicated `Credential` model
- **Package model**: Removed `url`, `username`, `password` columns — replaced by `credential_id` FK (required)
- **CreateAuthJson removed**: Replaced by inline auth URLs (RFC 3986)
- **Code lengths**: `webhook_secret` changed from 40 to 64 chars, `reference` from 20 to 32 chars
- **SatisConfig**: Refactored to fluent builder implementing `Stringable`

### New Features

- `Credential` model with contract, factory, HasTenancy, and display_name accessor
- `ValidateCredential` action for standalone credential validation
- `MergeSatisPackagesJson` action for merging multi-credential build snapshots
- `PackageData` and `RepositoryData` DTOs
- Builds grouped by credential for separate satis runs
- Inline auth URLs (RFC 3986 percent-encoded) instead of auth.json
- Retry with exponential backoff on rate-limiting (HTTP 429)
- Sanitization of inline credentials from URLs in output
- SatisConfig fluent API: `httpBasic()`, `repository()`, `require()`, `outputDir()`

### Migration Guide

See the upgrade guide in the repository for migrating from v1.x to v2.0.

## 1.17.2 - 2026-03-04

### What's Changed

#### Bug Fixes

* **fix: prevent duplicate authentication causing HTTP 400 on same-host packages** - The Authorization header was being added to ALL packages with credentials in satis.json, while auth.json also provided http-basic for the same hosts. This dual authentication caused HTTP 400 errors from servers rejecting duplicate credentials (e.g., `satis.filamentexamples.com`, `composer.fluxui.dev`).
  
  Now Authorization headers are only added when necessary:
  
  - **VCS/GitHub packages**: always (auth.json does not cover VCS)
  - **Composer packages with credential conflicts on the same host**: always (auth.json skips conflicted hosts)
  - **Composer packages without conflicts**: never (auth.json handles it)
  

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/1.17.1...1.17.2

## 1.17.1 - 2026-03-04

### What's Changed

#### Bug Fixes

* **fix: resolve build failure for same-URL packages with different credentials** - Composer caches HTTP responses and deduplicates repositories by URL, so when multiple packages share the same repository URL but use different credentials (e.g., different licenses on the same registry), only the first credential set was used. Now each unique credential set gets a unique URL suffix that HTTP servers normalize away, preventing cache collisions. Same-URL packages with identical credentials are also deduplicated into a single repository entry.

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/1.17.0...1.17.1

## 1.17.0 - 2026-03-03

### Added

- Support per-package credentials for same-domain repositories. Multiple packages from the same host (e.g. `packages.filamentphp.com`) can now use different credentials. Authorization headers are embedded directly in each repository's satis.json config, and `auth.json` only includes `http-basic` entries when all packages on a host share the same credentials.

## 1.16.0 - 2026-02-28

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/1.15.0...1.16.0

## 1.15.0 - 2026-02-18

### Changes

- **ProcessPackageDependency**: Restored original per-package behavior — now accepts a `Package` model and reads releases from the Composer cache directory (`provider-*.json` or `packages.json`) instead of the Satis build output
- Cache path is tenant-aware: `satis/{tenantPrefix}composer/cache/repo/{folder}/`
- **SyncTenantPackages / SyncTokenPackages**: Dispatch `ProcessPackageDependency` per package after successful build
- **DependencyPackages command**: Dispatches job per package, shows count in output

## 1.14.8 - 2026-02-18

### Bug Fixes

- Fix Pint code style issues
- Fix PHPStan error: add type annotation for Token model in `EnsureUserHasLicense` middleware
- Update `SatisConfigTest`: verify `options` header only on GitHub VCS repos, add test confirming Composer repos exclude `options`
- Process releases and dependencies even on partial build success (from 1.14.7)

## 1.14.7 - 2026-02-18

### Bug Fixes

- **SyncTenantPackages / SyncTokenPackages**: Process releases and dependencies even on partial build success — with `--skip-errors`, the `packages.json` is still generated for packages that built successfully
- **SyncTokenPackages**: Restore `ProcessPackageDependency::dispatch()` that was lost during refactoring
- Both jobs now check if `packages.json` exists before sanitizing and processing, instead of early-returning on build failure

## 1.14.6 - 2026-02-18

### Bug Fixes

- **SyncTenantPackages / SyncTokenPackages**: Delete generated `satis.json` config file after build completes, preventing credential leakage on disk

## 1.14.5 - 2026-02-18

### Bug Fixes

- **SatisConfig**: Only add `options.http.header` (Authorization) for GitHub VCS repositories. Composer-type repositories now authenticate exclusively via `auth.json` in COMPOSER_HOME, fixing HTTP 400 errors caused by duplicate/conflicting authentication

## 1.14.4 - 2026-02-18

### Bug Fixes

- **SyncTenantPackages / SyncTokenPackages**: Add missing `--skip-errors` flag to satis build commands, allowing builds to continue past individual package errors

## 1.14.3 - 2026-02-18

### Bug Fixes

- **satis config**: Move `secure-http` from top-level to `config` object — it's a Composer config option, not a Satis schema property

## 1.14.2 - 2026-02-18

### Bug Fixes

- **SatisConfig**: Normalize config keys from underscores to hyphens (`output_html` → `output-html`, `minimum_stability` → `minimum-stability`, `secure_http` → `secure-http`, `skip_dev` → `skip-dev`) to match the Satis JSON schema, fixing `The json config file does not match the expected JSON schema` error
- Added recursive `normalizeKeys()` method to handle already published configs with underscore keys

## 1.14.1 - 2026-02-18

### Bug Fixes

- **SyncTokenPackages**: Set `COMPOSER_HOME` environment variable and create `auth.json` via `CreateAuthJson` action, fixing `The HOME or COMPOSER_HOME environment variable must be set` error during token builds

## 1.14.0 - 2026-02-18

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/1.13.1...1.14.0

## 1.13.1 - 2026-02-17

### What's Changed

#### Bug Fixes

- **Skip `composer-plugin-api` in dependency processing** — Prevents `composer-plugin-api` from being listed as a package dependency alongside `php`, `ext-*`, and `lib-*`

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/1.13.0...1.13.1

## 1.13.0 - 2026-02-17

### What's Changed

#### New Features

- **Contract/Interface pattern for all models** — Added 8 contract interfaces (`PackageContract`, `TokenContract`, `DependencyContract`, `PackageReleaseContract`, `PackageDownloadContract`, `DependencyPackageReleaseContract`, `PackageTokenContract`, `PackagistContract`) ensuring custom models implement required methods
- **ModelResolver validation with cache** — `ModelResolver` now validates that configured models implement their corresponding contract and caches resolved classes for performance
- **Container bindings** — All contracts are bound in the service container, enabling dependency injection via interfaces

#### Config Changes

- Added `package_token` to the `models` config array
- Updated models config comment to reference contracts

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-satis/compare/1.12.0...1.13.0

## 1.12.0 - 2026-02-17

### What's Changed

- **feat:** Dispatch `ValidatePackageCredentialsJob` automatically on package creation to validate credentials via queue

## 1.11.1 - 2026-02-17

### What's Changed

- **refactor:** Remove unused `PackageDownloadObserver` and `PackageReleaseObserver` (empty methods)
- **refactor:** Remove cache clearing logic from all observers (`PackageObserver`, `DependencyObserver`, `TokenObserver`)
- **fix:** Generate `webhook_secret` only for Github type packages (Composer packages get null)
- **fix:** Remove `username` and `webhook_secret` from Package `$hidden` (keep only `password`)

## 1.10.1 - 2026-02-17

### What's Changed

- **fix:** Default release time to current ISO 8601 date (`2024-02-12T14:56:55+00:00`) when `time` is null in package version data

## 1.11.0 - 2026-02-17

### Feature

- Add `datetime` cast to `PackageRelease::time` field (converts ISO 8601 string to Carbon instance)

## 1.10.0 - 2026-02-17

### What's Changed

- **fix:** Align model relationships with app naming conventions
  - Rename `releases()` to `packageReleases()` and `downloads()` to `packageDownloads()` on Package model
  - Add `packageRelease()` HasOne relationship (latest version) to Package
  - Add `packageReleaseRequires()` HasMany to Dependency and PackageRelease
  - Add `dependencyPackageRelease` to ModelResolver and config for extensibility
  

## 1.9.2 - 2026-02-17

### What's Changed

- **feat:** Add \\ static factory method that accepts \\ for flexible enum instantiation
- Add tests for \\ covering string values, self instances, and invalid values

## 1.9.1 - 2026-02-17

### PHPDoc & PHPStan Improvements

#### PHPDoc

- Added `@property` and `@property-read` annotations to all 8 models: Package, Token, Dependency, DependencyPackageRelease, PackageDownload, PackageToken, Packagist, PackageRelease
- Documented virtual attributes (`folder`, `name_provider`, `composer_command`, `webhook_url`, `composer_repository`)
- Documented all relationship properties with typed collections

#### PHPStan

- Fixed `EloquentTokenProvider` type safety (`retrieveByToken`, `updateRememberToken`, `retrieveByCredentials`)
- Regenerated baseline: reduced from 25 to 10 ignored errors

## 1.9.0 - 2026-02-17

### EloquentTokenProvider Refactored

#### Breaking Changes

- Removed `Hasher` dependency from `EloquentTokenProvider` constructor (now receives only the model class)
- `validateCredentials()` now always returns `true` (authentication is handled by credential lookup)
- `retrieveById()` uses `getAuthIdentifierName()` (model `id`) instead of `getAuthPasswordName()`

#### New Features

- Added `withQuery()` / `getQueryCallback()` for query customization before user retrieval
- Added `getModel()` / `setModel()` accessors
- Added `createModel()` and `newModelQuery()` following Laravel's standard Eloquent provider pattern
- `retrieveByCredentials()` now supports array values (`whereIn`), closures, and `Arrayable` instances

#### Fixes

- Updated `LaravelSatisServiceProvider` to match new constructor signature

## 1.8.2 - 2026-02-17

### Token Auth Simplification

- Removed `getAuthIdentifierName()` and `getAuthIdentifier()` overrides from Token model (uses default `id` from Authenticatable trait)
- Kept only `getAuthPasswordName()` override returning `'token'`
- Updated `EloquentTokenProvider` to use `getAuthPasswordName()` for token lookup and `getAuthPassword()` for credential validation
- Updated TokenTest to verify auth password instead of auth identifier

## 1.8.1 - 2026-02-17

### Token Model Enhancements

- Added `email` default value `'token'` in migration and model `$attributes`
- Added virtual attribute `composer_command` — generates `composer global config http-basic.{host} token {token}`
- Added virtual attribute `composer_repository` — generates `composer config repositories.{name} composer {url}`
- Updated TokenFactory to use `'token'` as default email

## 1.8.0 - 2026-02-17

### Refactored Models & Traits

#### GenerateCode Trait

- Rewritten to use generic `generateCode(string $column)` method with database uniqueness check
- Added abstract methods `getColumnCode()` and `getLengthCode()` that models must implement
- Added `getLengthCodeByColumn()` helper with fallback to 8 characters
- Removed old methods: `generateUniqueCode()`, `generateToken()`, `generateWebhookSecret()`, `generateReference()`

#### Package Model

- Implemented `getColumnCode()` and `getLengthCode()` for `webhook_secret` (40) and `reference` (20)
- Added virtual attributes: `folder`, `name_provider`, `composer_command`, `webhook_url`
- Named webhook route `webhooks.github` for URL generation

#### Token Model

- Implemented `getColumnCode()` and `getLengthCode()` for `token` (64)
- Now uses `Illuminate\Auth\Authenticatable` trait with `AuthenticatableContract` interface
- Overrides `getAuthIdentifierName()`, `getAuthIdentifier()`, and `getAuthPasswordName()` for token-based auth

#### PackageRelease Model

- Added virtual attribute `name` (combines package name and version)

#### Tests

- Rewrote GenerateCodeTest for new API (10 tests covering columns, lengths, generation, uniqueness)
- Updated TokenFactory to use `generateCode('token')`
- Total: 192 tests, 346 assertions

## 1.7.0 - 2026-02-17

### Intelligent Validation with Timestamp Comparison

#### ValidateTenantSatisBuild

- Compares `packages.json` modification time with `Package::max('updated_at')`
- Only triggers rebuild (`SyncTenantPackages`) when packages have been updated since the last build
- Skips unnecessary rebuilds when builds are already up to date
- Falls back to rebuild if `packages.json` does not exist

#### ValidateTokenSatisBuild

- Compares `packages.json` modification time with pivot table `updated_at` timestamp
- Only triggers rebuild (`SyncTokenPackages`) when token-package associations changed since last build
- Checks tenant build exists before attempting token validation
- Falls back to rebuild if token build is missing or has empty/invalid content

#### auth.json Support

- New `CreateAuthJson` action generates `auth.json` with `http-basic` credentials for Composer-type packages
- `SyncTenantPackages` now sets `COMPOSER_HOME` environment variable pointing to the auth.json directory
- Enables authenticated access to private Composer repositories during Satis builds
- Automatically filters out GitHub packages (they use different auth mechanism)

#### Tests

- 13 new tests covering all validation scenarios and auth.json generation
- Total: 189 tests, 343 assertions

## 1.6.0 - 2026-02-17

### New Artisan Commands

#### satis:clean

- Removes all Satis repository builds from storage
- Includes confirmation prompt to prevent accidental deletion
- Use `--force` flag to skip confirmation (useful for CI/CD)

#### satis:sanitize

- Removes `transport-options` (credentials) from all Satis JSON files
- Iterates through all directories in the Satis storage path
- Uses the existing `SanitizeSatisPackages` action for consistency
- Scheduled daily by default

#### satis:token-build

- Builds Satis repository for token-specific packages
- Use `--token=ID` to build for a specific token
- Without options, builds for all tokens that have packages
- Dispatches `SyncTokenPackages` job for each token
- Scheduled weekly by default

#### Other Changes

- Updated `config/satis.php` with new schedule entries (`token_build`, `sanitize`)
- Registered all new commands in ServiceProvider with scheduling support
- Pint code style fixes (line endings)

#### Available Commands Summary

| Command | Description |
|---------|-------------|
| `satis:build` | Build Satis repository (tenant-based) |
| `satis:token-build` | Build Satis repository (token-based) |
| `satis:validate` | Validate Satis builds and credentials |
| `satis:clean` | Clean all Satis builds from storage |
| `satis:sanitize` | Remove credentials from Satis JSON files |
| `dependency:packages` | Process package dependencies |

#### Tests

- 11 new tests for the 3 commands
- Total: 176 tests, 324 assertions

## 1.5.1 - 2026-02-17

### What's Changed

#### New Features

- **`is_dev` field on Package**: Boolean field to differentiate `composer require` from `composer require --dev` packages
- **Configurable queue timeout**: New `config('satis.queue.timeout')` option (default: 86400s / 24h) applied to all jobs
- **Sanitize transport-options**: `SanitizeSatisPackages::sanitizeDirectory()` removes credential-containing `transport-options` from Satis JSON output files (p2/ and include/ directories)

#### Improvements

- **Post-build sanitization**: `SyncTenantPackages` and `SyncTokenPackages` automatically sanitize JSON files after successful builds
- **Post-build dependency processing**: `SyncTenantPackages` dispatches `ProcessPackageDependency` after successful builds
- **Factory state**: New `dev()` factory state for creating dev packages

#### Internal

- Updated PHPStan baseline
- Applied Pint code formatting
- Added tests for is_dev, sanitizeDirectory, and transport-options removal (158 tests, 265 assertions)

## 1.5.0 - 2026-02-17

### Added

- `AddDependencyDefaultByPackage` job — auto-creates a Package for private dependencies, copying type/url/credentials from the parent package
- `ProcessPackageDependency` action now dispatches `AddDependencyDefaultByPackage` when a dependency is detected as private

### Changed

- `ProcessPackageDependency` action: removed `resolveType()` method (type detection now delegated to `DependencyObserver` via `Packagist::getDependencyType()`)
- `ProcessPackageDependency` action: `firstOrCreate` now passes initial `versions` array, uses `collect()` for unique version management, and handles array version values with `implode(',')`
- `ProcessPackageDependency` action: `execute()` now accepts optional `$package` parameter for dispatching dependency jobs

## 1.4.4 - 2026-02-17

### Added

- `Packagist::getDependencyType()` — resolves dependency type by checking local cache first, then querying Packagist API (`repo.packagist.org/p2`)
- `Packagist::getRepoByPackagist()` — HTTP lookup against Packagist API with `ConnectionException` fallback to private

### Changed

- `DependencyObserver::creating()` — now always sets the type using `Packagist::getDependencyType()` for names containing `/`, and `DependencyType::Public` for names without `/` (e.g. `php`, `ext-mbstring`)

## 1.4.3 - 2026-02-17

### Fixed

- Fixed migration stubs using old config key `laravel-satis.*` instead of `satis.*`
- Fixed null `table_prefix` handling in models and migration stubs — replaced `config('satis.table_prefix', 'satis_')` with `(config('satis.table_prefix') ?? '')` to properly support null values

## 1.4.2 - 2026-02-17

### Changed

- Allow `table_prefix` config to be `null` for unprefixed table names
- Added null `table_prefix` tests for all models (Package, Token, Dependency, PackageRelease, PackageDownload, Packagist)

## 1.4.1 - 2026-02-17

### Added

- Support for `null` `composer_prefix` — serves composer routes without a URL prefix (e.g. `/packages.json` instead of `/satis/packages.json`)
- Handles tenancy prefix correctly when `composer_prefix` is `null`

## 1.4.0 - 2026-02-17

### Removed

- Removed `satis:install` command — the `satis.json` is now generated at runtime from `config/satis.php` values
- Removed `stubs/satis.json.stub` — no longer needed

## 1.3.5 - 2026-02-17

### Changed

- Renamed config file from `config/laravel-satis.php` to `config/satis.php`
- Updated all config references from `config('laravel-satis.*')` to `config('satis.*')`

## 1.3.4 - 2026-02-17

### Fixed

- Updated Boost guidelines with missing config options (`satis_binary`, `auth`, `tenancy.ownership_relationship`, `secure_http`)
- Added `satis:install` command to Boost artisan commands reference
- Added Installation section to SKILL.md with `satis:install` usage
- Removed `setHomepage` from SatisConfig example (auto-injected during builds)

## 1.3.3 - 2026-02-17

### Changed

- Removed `homepage` option from `satis:install` command (automatically injected during builds)

## 1.3.2 - 2026-02-17

### Fixed

- Fixed pt_BR translation for public dependency type (`Publica` → `Pública`)

## 1.3.1 - 2026-02-17

### Fixed

- Corrected `vendor:publish` tag names to `satis-config` and `satis-migrations`

## 1.3.0 - 2026-02-17

### Added

- `satis:install` command to publish `satis.json` to the project root with interactive setup
  
  - Prompts for repository name
  - Supports `--name` and `--force` options
  - Confirms before overwriting an existing `satis.json`
  
- PHPStan/Larastan static analysis configuration (`phpstan.neon.dist` + baseline)
  
