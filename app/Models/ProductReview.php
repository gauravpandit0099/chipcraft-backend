<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    /* mass assignable review fields */
    protected $fillable = ['product_id', 'user_id', 'rating', 'comment'];

    /* review belongs to user */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /* review belongs to product */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    
}