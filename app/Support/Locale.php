<?php

namespace App\Support;

/** EN/BN localisation helpers. */
class Locale
{
    public const SUPPORTED = ['en', 'bn'];

    /** True on public requests: models then serialise translated fields and hide the raw `translations` column. */
    public static bool $public = false;

    public static function current(): string
    {
        return app()->getLocale();
    }

    /** Non-empty check that also treats arrays of blanks (e.g. ['', '']) as empty. */
    public static function filled($value): bool
    {
        if (is_array($value)) {
            foreach ($value as $v) {
                if (self::filled($v)) {
                    return true;
                }
            }

            return false;
        }

        return is_string($value) ? trim(strip_tags($value)) !== '' : $value !== null;
    }
}
