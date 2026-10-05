<?php

declare(strict_types=1);

/**
 * @package Localzet Events
 * @link https://github.com/localzet/Events
 * @author Ivan Zorin <creator@localzet.com>
 * @copyright Copyright (c) 2026 Localzet Group
 * @license https://www.gnu.org/licenses/agpl-3.0 GNU Affero General Public License v3.0 or later
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use localzet\Events;

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "OK: $message\n";
}

final class StaticHandler
{
    private function __construct() {}
    public static function handle(mixed $data): mixed { return $data; }
}

final class InstanceHandler
{
    public function handle(mixed $data): mixed { return $data; }
}

$id = Events::on('regression.*', static fn() => 'prefix');
check(Events::off('regression.*', $id) === 1 && !Events::has('regression.test'), 'Wildcard listeners can be removed');
check(Events::off('regression.*', $id) === 0, 'Repeated removal reports no listener');
Events::on('order', static fn() => 'exact-first');
Events::on('order*', static fn() => 'prefix-second');
Events::on('order', static fn() => 'exact-third');
check(Events::emit('order', null) === ['exact-first', 'prefix-second', 'exact-third'], 'Exact and prefix listeners retain registration order');
$list = array_filter(Events::list(), static fn(array $item): bool => in_array($item[0], ['order', 'order*'], true));
check(count($list) === 3, 'Listing preserves exact and wildcard listeners with the same prefix');
Events::on('static', [StaticHandler::class, 'handle']);
check(Events::emit('static', 42) === [42], 'Static handlers do not require constructing their class');
Events::on('instance', [InstanceHandler::class, 'handle']);
check(Events::emit('instance', 42) === [42], 'Class-based instance handlers remain supported');
foreach ([[], ['unknown'], ['missing-class', 'missing-method']] as $invalid) {
    try {
        Events::on('invalid', $invalid);
        throw new RuntimeException('Invalid listener accepted.');
    } catch (InvalidArgumentException) {
        check(!Events::has('invalid'), 'Invalid listener does not modify registry');
    }
}
Events::on('halt', static fn() => null);
Events::on('halt', static fn() => false);
Events::on('halt', static fn() => 'unreachable');
check(Events::emit('halt', null) === [null, false], 'False stops propagation');
check(Events::emit('halt', null, true) === false, 'Halt returns first non-null response');
Events::on('error', static fn() => throw new RuntimeException('expected'));
Events::on('error', static fn() => 'continued');
$response = Events::emit('error', null);
check($response[0] instanceof RuntimeException && $response[1] === 'continued', 'Listener exceptions preserve existing collection behavior');
