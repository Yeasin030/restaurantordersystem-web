<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $table = 'menu_items';

    protected $fillable = [
        'restaurant_id',
        'category_id',
        'name_en',
        'name_bn',
        'description_en',
        'description_bn',
        'image_path',
        'base_price',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
