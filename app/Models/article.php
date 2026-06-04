<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;
    protected $table = 'articles';
    protected $fillable = ['user_id','category_id','status_id','view_number','Title','Content','Image'];
    public $timestamps = true;
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function priority()
    {
        return $this->belongsTo(Priority_level::class);   
}
    public function status()
    {
        return $this->belongsTo(Status::class);   
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category__lists', 'article_id', 'category_id');
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'tag__lists', 'article_id', 'tag_id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, 'article_id', 'id');
    }
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favor__lists', 'article_id', 'user_id');
    }
    public function historyByUsers()
    {
        return $this->belongsToMany(User::class, 'history__lists', 'article_id', 'user_id');
    }
}
