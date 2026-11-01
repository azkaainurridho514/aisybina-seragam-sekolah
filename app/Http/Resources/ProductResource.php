<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** @mixin \App\Models\Product */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'slug'            => $this->slug,
            'description'     => $this->description,
            'price'           => (float) $this->price,
            'price_formatted' => 'Rp ' . number_format((float) $this->price, 0, ',', '.'),
            'is_active'       => $this->is_active,
            'category'        => $this->category
                ? ['id' => $this->category->id, 'name' => $this->category->name]
                : null,
            'images'  => $this->images->map(fn ($image) => [
                'id'  => $image->id,
                'url' => asset($image->path), 
            ])->values(),
            'options'         => $this->options->map(fn ($option) => [
                'title' => $option->option_title,
                'value' => $option->option_value,
            ])->values(),
        ];
    }
}