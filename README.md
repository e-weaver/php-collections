# PHP Collections

Ditch clunky `array_*` functions. A standalone, lightweight PHP Collections library providing map, filter, reduce, and more without massive frameworks. If you love Laravel Collections but are working in vanilla PHP, WordPress, or a micro-framework, this is for you!

## Features
- Completely Immutable: Operations like `map()` or `filter()` return a fresh `Collection` instance so your original data remains untouched.
- `Countable` & `IteratorAggregate`: Loop through collections with `foreach` or call `count()` on them just like normal arrays.
- Zero Dependencies: Pure vanilla PHP 7.4+.

## Installation

```bash
composer require e-weaver/php-collections
```

## Quick Start

```php
use Eweaver\Collections\Collection;

$users = [
    ['id' => 1, 'name' => 'Alice', 'role' => 'admin', 'active' => true],
    ['id' => 2, 'name' => 'Bob', 'role' => 'editor', 'active' => false],
    ['id' => 3, 'name' => 'Charlie', 'role' => 'editor', 'active' => true],
];

// Chain methods fluently!
$activeEditors = Collection::make($users)
    ->filter(fn($user) => $user['active'])
    ->reject(fn($user) => $user['role'] === 'admin')
    ->pluck('name')
    ->map(fn($name) => strtoupper($name))
    ->toArray();

print_r($activeEditors);
// Array ( [0] => CHARLIE )
```

## Available Methods

### `make(array $items)`
Creates a new collection instance.

### `map(callable $callback)`
Iterates through the collection and passes each value to the given callback. Returns a new collection with the modified items.

### `filter(callable $callback = null)`
Filters the collection using the given callback, keeping only items that pass the truth test.

### `reject(callable $callback)`
The inverse of filter. Removes items that pass the truth test.

### `reduce(callable $callback, $initial = null)`
Reduces the collection to a single value by passing the result of each iteration into the next iteration.

### `pluck(string $value, string $key = null)`
Retrieves all of the values for a given key.

### `first(callable $callback = null, $default = null)`
Returns the first element in the collection that passes a given truth test.

### `last(callable $callback = null, $default = null)`
Returns the last element in the collection that passes a given truth test.

### `take(int $limit)`
Returns a new collection with the specified number of items. Pass a negative integer to take from the end.

### `contains(mixed $key, mixed $operator = null, mixed $value = null)`
Determines whether the collection contains a given item.

### `unique(string|callable $key = null)`
Returns all of the unique items in the collection.

### `merge(mixed $items)`
Merges the given array or collection with the original collection.

### `each(callable $callback)`
Iterates over the items in the collection and passes each item to a callback.

### `toArray()`
Converts the collection into a plain PHP array.

### `toJson()`
Converts the collection into a JSON serialized string.
