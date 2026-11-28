<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;

trait Sluggable
{
    /**
     * Boot the trait.
     *
     * @return void
     */
    public static function bootSluggable()
    {
        static::creating(function ($entity) {
            // Keep a slug that was set explicitly (e.g. the Excel import sets one
            // before the translated name exists).
            if (blank($entity->getAttributes()['slug'] ?? null)) {
                $entity->setSlug();
            }
        });

        // An update must never leave the slug empty: links to the record would break.
        static::updating(function ($entity) {
            if (blank($entity->getAttributes()['slug'] ?? null)) {
                $entity->setSlug();
            }
        });
    }

    /**
     * Set the slug attribute.
     *
     * @param string $value
     * @return void
     */
    public function setSlug($value = null)
    {
        if (is_null($value)) {
            $value = $this->getAttribute($this->slugAttribute);
        }

        $this->attributes['slug'] = $this->generateSlug($value);
    }

    /**
     * Generate slug by the given value.
     *
     * @param string $value
     * @return string
     */
    private function generateSlug($value)
    {
        $slug = str_slug($value) ?: slugify($value);

        if (blank(trim($slug, '-'))) {
            $slug = strtolower(class_basename($this)) . '-' . str_random(10);
        }

        $query = $this->where('slug', $slug)->withoutGlobalScope('active');

        if (array_has(class_uses($this), SoftDeletes::class)) {
            $query->withTrashed();
        }

        if ($query->exists()) {
            $slug .= '-' . str_random(8);
        }

        return $slug;
    }
}
