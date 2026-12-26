<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
    'category_id',
    'brand_id',
    'sku',
    'slug',
    'name',
    'name_ta',
    'short_description',
    'short_description_ta',
    'description',
    'description_ta',
    'hsn_code',
    'gst_rate',
    'unit',
    'is_active',
    'is_featured',
    
];
    protected $casts = ['gst_rate' => 'decimal:2', 'is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function prices(): HasMany { return $this->hasMany(ProductPrice::class); }
    public function inventory(): HasOne { return $this->hasOne(Inventory::class); }
}
