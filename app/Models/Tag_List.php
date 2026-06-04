<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag_List extends Model
{
    /** @use HasFactory<\Database\Factories\TagListFactory> */
    use HasFactory;
    protected $table = 'tag__lists';
    protected $fillable = ['article_id', 'tag_id'];
    public $timestamps = false;
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id', 'id');
    }
    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id', 'id');
    }
}
