<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Priority_level extends Model
{
    /** @use HasFactory<\Database\Factories\PriorityLevelFactory> */
    use HasFactory;
    protected $table = 'priority_levels';
    protected $fillable = ['Name'];
    public $timestamps = false;
    public function articles()
    {
        return $this->hasMany(Article::class, 'priority_id', 'id');
    }
}
