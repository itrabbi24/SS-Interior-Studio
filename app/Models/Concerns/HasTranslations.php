<?php

namespace App\Models\Concerns;

use App\Support\Locale;

/**
 * Per-row translations stored in the `translations` JSON column: {"bn": {"title": "..."}}.
 * Models list their translatable columns in $translatable. On public requests toArray() swaps in the
 * current locale's values (blank → English fallback) and hides the raw column; admin requests get raw data.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(['translations' => 'array']);
    }

    /** Translated value of a column for the current locale, falling back to the original. */
    public function tr(string $field)
    {
        $value = $this->translations[Locale::current()][$field] ?? null;

        return Locale::filled($value) ? $value : $this->{$field};
    }

    public function toArray()
    {
        $data = parent::toArray();
        if (Locale::$public) {
            $tr = $this->translations[Locale::current()] ?? [];
            foreach ($this->translatable ?? [] as $field) {
                if (array_key_exists($field, $data) && Locale::filled($tr[$field] ?? null)) {
                    $data[$field] = $tr[$field];
                }
            }
            unset($data['translations']);
        }

        return $data;
    }
}
