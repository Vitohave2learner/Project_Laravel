<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'comment',
    ];

    // Relasi review dengan customer
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi review dengan produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
