<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'slug', 'id'];
    protected static function booted()
    {
        static::creating(function ($product) {
            $product->slug = static::createUniqueSlug($product->name);
        });
    }
    public static function createUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }
        return $slug;
    }
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
