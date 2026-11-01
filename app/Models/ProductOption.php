<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductOption extends Model
{
    use HasUuids;

    protected $fillable = ['product_id', 'option_title', 'option_value'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}