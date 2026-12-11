<?php

namespace App\Policies;

use App\Models\User;

/**
 * Authorization for inventory records (products, categories, item types,
 * warehouses).
 *
 * Reads are available to any authenticated account (employees browse
 * requestable assets); writes are admin-only. This mirrors the `admin`
 * route middleware as defense in depth — previously this policy allowed
 * everything and was never invoked, implying protection that wasn't there.
 */
class InventoryPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, $model): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, $model): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, $model): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, $model): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, $model): bool
    {
        return $user->isAdmin();
    }
}
