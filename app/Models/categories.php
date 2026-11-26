<?php

namespace App\Models;

use Database\Factories\CategoriesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class categories extends Model
{
    /** @use HasFactory<CategoriesFactory> */
    use HasFactory;

    protected $fillable = ['name'];

    protected static function newFactory(): CategoriesFactory
    {
        return CategoriesFactory::new();
    }

    public function books()
    {
        return $this->hasMany(books::class, 'category_id');
    }
}
