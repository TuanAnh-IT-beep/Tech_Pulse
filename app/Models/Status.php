<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    /** @use HasFactory<\Database\Factories\StatusFactory> */
    use HasFactory;
    protected $table = 'statuses';
    protected $fillable = ['Value'];
    public $timestamps = false;
    public function articles()
    {
        return $this->hasMany(Article::class, 'status_id', 'id');
    }
}
