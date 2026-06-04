<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory;
    protected $table = 'roles';
    protected $fillable = ['Name'];
    public $timestamps = false;
    public function users()
    {
        return $this->hasMany(User::class, 'Role_id', 'id');
    }
}
