# Changelog

All notable changes to `pollora/meta` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.6] - 2026-12-31

### Changed

- `pollora/discovery` 0.4 is accepted next to the 0.1 to 0.3 lines and 1.x. Its only break is the cache manager, which this package does not use: nothing to do on a project.

## [0.1.5] - 2026-12-10

### Changed

- A negative object id given to `WordPressMetaStore::delete()` or `replaceAll()` is now ignored: WordPress reads it as its absolute value and would have cleared the meta of another object. Needed by `php-stubs/wordpress-stubs` 7.2.0, which types the id of `delete_metadata()` as `int<0,max>`. The integration test of sanitization no longer relies on the content of a `<script>`, which WordPress 7.2 now drops from kses output.
- Development only, nothing to do on a project: require Patchwork 2.2.6, which fixes directory iteration (antecedent/patchwork#235), so a mutation score is not computed from broken test runs.

## [0.1.4] - 2026-11-26

### Fixed

- Reading a string-backed enum meta from a boolean or a float (a JSON value sent through REST, or written by `update_post_meta()`) raised a `TypeError` from `BackedEnum::tryFrom()` instead of reading as unreadable: `sanitize()` (the `sanitize_callback`) did not empty the value and the REST write failed with a 500. The value now reads as unreadable: `sanitize()` empties it, `toPhp()` throws `InvalidMetaValueException`, like any other value that is not a case. A whole number still reads as its digits

### Changed

- A declared `sanitize` callback that is not callable when the meta is registered is looked up again when a value is sanitized, and throws `InvalidMetaDefinitionException` if it still is not callable, instead of failing inside WordPress
- Reading the meta inventory when `$wpdb` is not an instance of `wpdb` throws a `LogicException` that says so

## [0.1.3] - 2026-11-23

### Fixed

- A meta declared with `#[Meta(revisions: true)]` on a post type that does not support `revisions` was silently not registered (`register_meta()` returns `false`, and its `_doing_it_wrong()` notice is hidden without `WP_DEBUG`). Registration now throws an `InvalidMetaDefinitionException` naming the class, the property and the post type, before any meta of the declaration is registered (#32)

## [0.1.2] - 2026-11-23

### Changed
- Accepts `pollora/discovery` ^0.3 (`^0.1 || ^0.2 || ^0.3 || ^1.0`)

## [0.1.1] - 2026-11-19

### Changed

- The tests run against `pollora/colt` 11 (`require-dev` `^11.0`, it was `^10.0.1`). The package does not require Colt: it only registers a Colt model when one is installed
- Accepts `pollora/discovery` 0.2 (`^0.1 || ^0.2 || ^1.0`)

## [0.1.0] - 2026-10-15

### Added

- The typed meta classes of the Pollora framework as a package of their own, class names unchanged: `MetaAccessor` (`of()`, `schemas()`, `schemaFor()`, `extend()`), the fluent `MetaRecord` (`set()`, `fill()` and `save()` return the record), `MetaSchemaBuilder`, `MetaSchemaRepository`, `MetaAuditor`, `MetaUiDrivers`, the value caster, the WordPress adapters (`register_meta()`, the meta API, the REST validation of rules, the inventory of stored rows), `MetaDiscovery` and `MetaUiDriverConformance`
- The ports that bind them to an environment: `MetaStoreInterface`, `MetaRegistryInterface`, `MetaInventoryInterface`, `MetaValidatorInterface` and `MetaUiDriver`. The framework implements the validator with Laravel's
- It runs without Laravel: its classes reach for nothing in Illuminate, which an architecture test keeps. A UI driver is built by any PSR-11 container
