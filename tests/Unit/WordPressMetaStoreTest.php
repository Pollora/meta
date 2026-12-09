<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use Pollora\Meta\Domain\Enums\MetaObjectType;
use Pollora\Meta\Infrastructure\Adapters\WordPressMetaStore;

beforeEach(function (): void {
    Functions\when('wp_slash')->alias(fn (string $value): string => addslashes($value));
});

it('reads the raw stored value, without the registered default', function (): void {
    Functions\expect('get_metadata_raw')->once()->with('post', 42, 'capacity', true)->andReturn('250');

    expect((new WordPressMetaStore)->get(MetaObjectType::Post, 42, 'capacity'))->toBe('250');
});

it('writes through update_metadata(), slashed', function (): void {
    Functions\expect('update_metadata')->once()->with('term', 7, 'path', 'C:\\\\dir');

    (new WordPressMetaStore)->update(MetaObjectType::Term, 7, 'path', 'C:\\dir');
});

it('deletes through delete_metadata()', function (): void {
    Functions\expect('delete_metadata')->once()->with('post', 42, 'starts_at');

    (new WordPressMetaStore)->delete(MetaObjectType::Post, 42, 'starts_at');
});

it('never deletes the meta of an id that is not an object, as WordPress would read a negative id as its absolute value', function (int $id): void {
    Functions\expect('delete_metadata')->never();
    Functions\expect('add_metadata')->never();

    $store = new WordPressMetaStore;
    $store->delete(MetaObjectType::Post, $id, 'starts_at');
    $store->replaceAll(MetaObjectType::Post, $id, 'room_ids', ['1', '2']);
})->with([-42, -1, 0]);

it('replaces every value of a key: the old ones are deleted, the new ones added in order', function (): void {
    Functions\expect('delete_metadata')->once()->with('post', 42, 'room_ids');
    Functions\expect('add_metadata')->once()->with('post', 42, 'room_ids', 'a')->ordered();
    Functions\expect('add_metadata')->once()->with('post', 42, 'room_ids', 'b')->ordered();

    (new WordPressMetaStore)->replaceAll(MetaObjectType::Post, 42, 'room_ids', ['a', 'b']);
});
