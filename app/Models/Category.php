<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** Business-logic kinds; behaviour keys off this, not the display name. */
    public const KINDS = ['asset', 'license', 'accessory', 'consumable', 'component'];

    protected $fillable = [
        'name',
        'prefix',
        'kind',
        'description',
    ];

    protected static function boot()
    {
        parent::boot();

        // Derive the kind once, at creation, when none was chosen (seeders,
        // tests, older forms). Renaming a category afterwards deliberately
        // does NOT re-derive it, so a rename cannot change behaviour.
        static::creating(function ($category) {
            if (empty($category->kind)) {
                $category->kind = static::kindForName((string) $category->name);
            }
        });
    }

    public static function kindForName(string $name): string
    {
        $name = strtolower($name);

        return match (true) {
            str_contains($name, 'licen') => 'license',
            str_contains($name, 'accessor') => 'accessory',
            str_contains($name, 'consum') => 'consumable',
            str_contains($name, 'component') => 'component',
            default => 'asset',
        };
    }

    /**
     * The kind behaviour should key off. Falls back to the name only for
     * rows that predate the kind column and have not been backfilled yet.
     * Views must use this (via data-kind / isLicense()), never their own
     * name-substring checks, or UI and server validation disagree for
     * renamed categories.
     */
    public function effectiveKind(): string
    {
        return ! empty($this->kind) ? $this->kind : static::kindForName((string) $this->name);
    }

    public function isLicense(): bool
    {
        return $this->effectiveKind() === 'license';
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
