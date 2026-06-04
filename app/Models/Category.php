<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = ['Name'];
    public $timestamps = false;
    public function articles()
    {
        return $this->belongsToMany(Article::class, 'category__lists', 'category_id', 'article_id');
    }
}
