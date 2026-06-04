<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model implements Authenticable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    protected $table = 'users';
    protected $fillable = ['FullName', 'Email', 'Password', 'Role_id', 'Avatar', 'BirthDate', 'Gender', 'PhoneNumber'];
    public $timestamps = false;
    public function role()
    {
        return $this->belongsTo(Role::class, 'Role_id', 'id');
    }
    public function articles()
    {
        return $this->hasMany(Article::class, 'user_id', 'id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'id');
    }
    public function favors()
    {
        return $this->hasMany(Favor_List::class, 'user_id', 'id');
    }
    public function history()
    {
        return $this->hasMany(History_List::class, 'user_id', 'id');
    }
}
