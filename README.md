# Localzet Events

[Русская документация](README.ru.md)

In-process event dispatch with exact and prefix listeners.

## Status and compatibility

By default, `emit()` returns an array of listener results, including exceptions thrown by listeners. A `false` result stops propagation. With `halt: true`, `emit()` skips exceptions and returns the first result other than `null` (including `0`, `false` and the empty string), or `null` if there is no such result.

## Dependencies

- `php`: `>=8.0`

## Installation

```sh
composer require localzet/events
```

## Example

```php
require __DIR__ . '/vendor/autoload.php';

use localzet\Events;

$id = Events::on('user.*', static fn(array $data, string $event): string => $event);
$responses = Events::emit('user.created', ['id' => 1]);
Events::off('user.*', $id);
```

A zero discount is a valid result, not a missing value:

```php
$listener = Events::on('cart.discount.lookup', static fn(): int => 0);
$discount = Events::emit('cart.discount.lookup', [], halt: true); // 0
Events::off('cart.discount.lookup', $listener);
```

`listeners()` returns matching callbacks; `list()` returns registered listeners with their names and IDs. Exact and prefix listeners run in registration order. Class-based instance handlers must support construction without arguments; static callbacks are not instantiated.

## Development checks

```sh
composer validate --strict
composer install
composer dump-autoload --optimize --strict-psr
composer lint
composer test
```

Installation, lint and autoload checks do not establish end-to-end behavior or production readiness.

[Historical usage notes](docs/legacy-readme.md) need verification against the current API.

## Author and license

Ivan Zorin (`localzet`), <creator@localzet.com>, https://www.localzet.com.
Source: https://github.com/localzet/Events. AGPL-3.0-or-later; [LICENSE](LICENSE). Original copyright and third-party licenses remain applicable.

[Authors](.github/AUTHORS.md) · [Contributing](.github/CONTRIBUTING.md) · [Security](.github/SECURITY.md)
