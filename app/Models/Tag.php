<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;
    protected $table = 'tags';
    protected $fillable = ['Name'];
    public $timestamps = false;
    public function articles()
    {
        return $this->belongsToMany(Article::class, 'tag__lists', 'tag_id', 'article_id');
    }
}
