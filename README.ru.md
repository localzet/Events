# Localzet Events

[English documentation](README.md)

Диспетчер событий внутри процесса с точными и префиксными подписками.

## Состояние и совместимость

Исключения обработчиков возвращаются в результатах emit(). false останавливает распространение; halt возвращает первый ненулевой результат.

## Зависимости

- `php`: `>=8.0`

## Установка

```sh
composer require localzet/events
```

## Пример

```php
require __DIR__ . '/vendor/autoload.php';

use localzet\Events;

$id = Events::on('user.*', static fn(array $data, string $event): string => $event);
$responses = Events::emit('user.created', ['id' => 1]);
Events::off('user.*', $id);
```

`listeners()` возвращает подходящие обработчики, `list()` — подписки с именами и ID. Точные и префиксные подписки вызываются в порядке регистрации. Обработчики, указанные как методы класса, должны допускать конструктор без аргументов; статические callbacks не требуют экземпляра.

## Проверки разработки

```sh
composer validate --strict
composer install
composer dump-autoload --optimize --strict-psr
composer lint
composer test
```

Установка, lint и автозагрузка не подтверждают сквозное поведение или готовность к эксплуатации.

[Исторические примеры](docs/legacy-readme.md) нужно сверять с текущим API.

## Автор и лицензия

Ivan Zorin (`localzet`), <creator@localzet.com>, https://www.localzet.com.
Source: https://github.com/localzet/Events. AGPL-3.0-or-later; [LICENSE](LICENSE). Сохраняются исходные уведомления авторов и лицензии сторонних компонентов.

[Authors](.github/AUTHORS.md) · [Contributing](.github/CONTRIBUTING.md) · [Security](.github/SECURITY.md)
