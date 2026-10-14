<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptionItem extends Model
{
    use HasUuids;
    protected $table = 'option_items';
    protected $fillable = [
        'option_id',
        'name',
        'value',
    ];

    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class);
    }
}
