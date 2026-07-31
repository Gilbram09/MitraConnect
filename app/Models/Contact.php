<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'email',
        'address',
        'maps',
    ];

    /**
     * Get the singleton contact record, memoized per request so pages that
     * render it more than once (e.g. the landing page + its footer) only
     * issue a single query.
     */
    public static function current(): ?self
    {
        return once(fn () => static::first());
    }
}
