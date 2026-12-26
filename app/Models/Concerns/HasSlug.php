<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Gives a model a unique, readable slug when it is created.
 *
 * The slug does not change when the title is edited, so existing links keep working.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (blank($model->slug)) {
                $model->slug = $model->generateUniqueSlug();
            }
        });
    }

    /**
     * The column the slug is made from, or null to use the model's name.
     */
    protected function slugSource(): ?string
    {
        return 'title';
    }

    protected function generateUniqueSlug(): string
    {
        $source = $this->slugSource();
        $base = $source ? Str::slug(Str::limit((string) $this->{$source}, 150, '')) : '';
        $base = $base ?: Str::kebab(Str::singular(class_basename($this)));

        $slug = $base;
        for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
