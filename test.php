<?php

require_once __DIR__ . '/vendor/autoload.php';

use Eweaver\Collections\Collection;

// Mock Dataset
$users = [
    ['id' => 1, 'name' => 'Alice', 'role' => 'admin', 'active' => true],
    ['id' => 2, 'name' => 'Bob', 'role' => 'editor', 'active' => false],
    ['id' => 3, 'name' => 'Charlie', 'role' => 'subscriber', 'active' => true],
    ['id' => 4, 'name' => 'David', 'role' => 'editor', 'active' => true],
    ['id' => 5, 'name' => 'Eve', 'role' => 'admin', 'active' => true],
];

// Goal: Get the uppercase names of all active users who are not admins.
$activeNonAdmins = Collection::make($users)
    ->filter(function ($user) {
        return $user['active'] === true;
    })
    ->reject(function ($user) {
        return $user['role'] === 'admin';
    })
    ->map(function ($user) {
        $user['name'] = strtoupper($user['name']);
        return $user;
    })
    ->pluck('name')
    ->toArray();

echo "Active Non-Admins:\n";
print_r($activeNonAdmins);

// Goal: Count users by role (using reduce)
$roleCounts = Collection::make($users)
    ->reduce(function ($carry, $user) {
        $role = $user['role'];
        $carry[$role] = ($carry[$role] ?? 0) + 1;
        return $carry;
    }, []);

echo "\nRole Counts:\n";
print_r($roleCounts);

// Goal: First and Last
$firstAdmin = Collection::make($users)->first(function ($user) {
    return $user['role'] === 'admin';
});

$lastActive = Collection::make($users)->last(function ($user) {
    return $user['active'] === true;
});

echo "\nFirst Admin:\n";
print_r($firstAdmin['name']);

echo "\n\nLast Active:\n";
print_r($lastActive['name']);

echo "\n\nSuccess!\n";
