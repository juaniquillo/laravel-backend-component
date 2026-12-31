# Changelog

## [0.14.1] - 2026-12-31

### Changed

- Document the 0.14.0 named-slot release in the changelog.

## [0.14.0] - 2026-12-31

### Added

- Named-slot support: SlotsComponent contract and HasSlots trait from juaniquillo/base-backend-component ^0.3.0, a slots channel on DefaultAttributeBag, and slot rendering in the shared third-party component partial. PropsComponent implements the contract; slots are runtime-only and excluded from toArray().

## [0.13.1] - 2026-12-25

### Changed

- Requires `juaniquillo/base-backend-component: ^0.2.0` (constraint-only; no API changes).

## [0.13.0] - 2026-12-24

### Changed (breaking)

- Requires PHP `^8.4` (PHP 8.3 is no longer supported).
- Rector added to dev tooling and QA (`composer rector`, `composer rector:check`), and the codebase modernized with the PHP 8.4 rule set.

## [0.12.1] - 2026-12-16

### Added

- New Tailwind theme primitives (all additive, existing keys unchanged):
  - `background`: `white`, `transparent`, `success-lighter`, `warning-lighter`, `secondary-lighter`, `warning-dark`, `secondary-light-dark`, `success-lighter-dark`, `warning-lighter-dark`, `secondary-lighter-dark`
  - `border`: `default`, `default-dark`, `strong`, `strong-dark`
  - `display`: `inline-flex`, `inline-flex-md`, `inline-flex-lg`
  - `text`: `xs`
  - `flex`: `justify-between`, `shrink-0`
  - `padding`: `chip`

## [0.12.0] - 2026-11-11

### Added

- `ComponentEnum::IFRAME` (`inline.iframe`) renders an `<iframe>` element with attributes and fallback content.

### Changed (breaking)

- Requires `juaniquillo/base-backend-component: ^0.1.0`. Framework-agnostic state (attributes, contents, settings, themes, paths, serialization) now lives in the base package; this package keeps only the Laravel Blade rendering layer.
- Deleted duplicated contracts, use the base package instead: `Contracts\AttributeBag`, `Contracts\BackendComponent`, `Contracts\Cache`, `Contracts\ComponentFromArray`, `Contracts\CompoundComponent`, `Contracts\ContentComponent`, `Contracts\ContentsComponent`, `Contracts\IndividualComponent`, `Contracts\PathComponent`, `Contracts\PropsComponent`, `Contracts\SettingsComponent`, `Contracts\ThemeComponent`, `Contracts\ThemeManager` are gone. Only `Contracts\LivewireComponent` and `Contracts\StaticFactory` remain.
- Deleted duplicated concerns, the base trait is composed instead: `Concerns\DeserializesComponents`, `Concerns\HasProps`, `Concerns\HasSettings`, `Concerns\IsThemeable`, `Concerns\IsThemeManager` are gone.
- Deleted `Cache\DefaultCache`, `Cache\FileCache`, `Cache\InvalidCacheArgumentException`, `Exceptions\IncorrectThemePathException`, `Exceptions\ThemeDoesNotExistsException`, `Utils\ThemeList`; use `Juaniquillo\BaseBackendComponent\Cache\*`, `Juaniquillo\BaseBackendComponent\Exceptions\*`, `Juaniquillo\BaseBackendComponent\Utils\ThemeList` instead.
- Deleted helpers `cache()`, `isComponent()`, `isBackedEnum()`; use `Juaniquillo\BaseBackendComponent\cache()`, `Juaniquillo\BaseBackendComponent\isComponent()`, `Juaniquillo\BaseBackendComponent\isBackedEnum()` instead.
- `toArray()` no longer serializes Livewire state (`isLivewire`, `livewireKey`, `livewireParams` are runtime-only, like props). Restored components are never Livewire; reapply `setLivewire*()` after `fromArray()` when needed.
- `Builders\ComponentBuilder` is now `Factories\ComponentFactory`.
- `Builders\LocalComponentBuilder` is now `Factories\LocalComponentFactory`.
- `Builders\LocalThemeComponentBuilder` is now `Factories\LocalThemeComponentFactory`.
- `Factories\ComponentFactory` is now `Deserializers\ComponentDeserializer`.
- `Factories\IndividualComponentFactory` is now `Deserializers\IndividualComponentDeserializer`.
- `Concerns\isFactory` (renamed to `Concerns\DeserializesComponents` in v0.11.0) is now `Juaniquillo\BaseBackendComponent\Concerns\DeserializesComponents`.
- `Contracts\StaticBuilder` is now `Contracts\StaticFactory`.

### Migration

| Old | New |
|---|---|
| `Juaniquillo\BackendComponents\Builders\ComponentBuilder` | `Juaniquillo\BackendComponents\Factories\ComponentFactory` |
| `Juaniquillo\BackendComponents\Builders\LocalComponentBuilder` | `Juaniquillo\BackendComponents\Factories\LocalComponentFactory` |
| `Juaniquillo\BackendComponents\Builders\LocalThemeComponentBuilder` | `Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory` |
| `Juaniquillo\BackendComponents\Factories\ComponentFactory` | `Juaniquillo\BackendComponents\Deserializers\ComponentDeserializer` |
| `Juaniquillo\BackendComponents\Factories\IndividualComponentFactory` | `Juaniquillo\BackendComponents\Deserializers\IndividualComponentDeserializer` |
| `Juaniquillo\BackendComponents\Concerns\isFactory` | `Juaniquillo\BaseBackendComponent\Concerns\DeserializesComponents` |
| `Juaniquillo\BackendComponents\Contracts\StaticBuilder` | `Juaniquillo\BackendComponents\Contracts\StaticFactory` |

`make()` and `fromArray()` are unchanged, update only the class names and imports.

## [0.10.1] - 2026-11-10

### Added

- `IsCachable::setCacheStore(CacheInterface $store)` injects a custom PSR-16 store per instance (e.g. `Cache::store('redis')`).
- `IsCachable::getCacheStore()` is now public.

## [0.10.0] - 2026-10-22

### Added

- `HasPath::getViewPath()` returns the Blade view name of a component: `backend-component::components.div`, or `components.div` for local components.
- `DivComponent::getViewPath()` (the class does not use the `HasPath` trait).
- Tests: `ResolveComponentTest` and `HasPathTest`.

### Changed

- Package components render their template with `@include` using `getViewPath()` instead of `x-dynamic-component`.
- `resolve-content` builds its output with `implode()` instead of `@foreach`, so Livewire 4 does not inject block markers into the rendered content.
- Component templates receive `$attributes` (a `ComponentAttributeBag`) and `$slot` (processed content) directly. The `attrs` prop is gone.

### Fixed

- Alpine-style attributes such as `@click="open = true"` render as-is. `x-dynamic-component` compiled attribute names into PHP variables (`$@click`), which broke components like `ModalUtil`.
- Template settings are no longer exposed as props, so they cannot leak into the HTML.

### Migration

If you published or overrode package templates, replace the `attrs` prop pattern:

```blade
@props(['attrs' => null])

<div {{ $attributes->merge($attrs?->getAttributes() ?? []) }}>
    {{ $attrs?->content }}{{ $slot }}
</div>
```

with:

```blade
<div {{ $attributes }}>{{ $slot }}</div>
```

Templates that need settings can keep reading `$settings` (a plain array that is never rendered).
