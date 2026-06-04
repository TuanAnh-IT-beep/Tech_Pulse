<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favor_List extends Model
{
    /** @use HasFactory<\Database\Factories\FavorListFactory> */
    use HasFactory;
    protected $table = 'favor__lists';
    protected $fillable = ['user_id', 'article_id'];
    public $timestamps = false;
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');

    }
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id', 'id');
    }
}
