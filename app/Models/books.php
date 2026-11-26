<?php

namespace App\Models;

use Database\Factories\BooksFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class books extends Model
{
    /** @use HasFactory<BooksFactory> */
    use HasFactory;

    protected $fillable = ['title', 'author', 'description', 'published_year', 'category_id'];

    public function category()
    {
        return $this->belongsTo(categories::class, 'category_id');
    }
}
