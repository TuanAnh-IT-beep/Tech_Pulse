<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category_List extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryListFactory> */
    use HasFactory;
    protected $table = 'category__lists';
    protected $fillable = ['article_id', 'category_id'];
    public $timestamps = false;
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id', 'id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
