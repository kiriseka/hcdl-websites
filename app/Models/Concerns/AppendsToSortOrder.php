<?php

namespace App\Models\Concerns;

/**
 * Places a newly created record at the end of its list instead of the top, unless a "sort" value was given.
 */
trait AppendsToSortOrder
{
    public static function bootAppendsToSortOrder(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->sort)) {
                $model->sort = (int) static::query()->max('sort') + 1;
            }
        });
    }
}
