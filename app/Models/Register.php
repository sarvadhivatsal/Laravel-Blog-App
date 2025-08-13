<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Register extends Authenticatable
{
    use Notifiable;
    protected $table = 'register';
     protected $fillable = ['name', 'email', 'password', 'role'];
     protected $hidden = ['password'];
     public function comments()
{
    return $this->hasMany(Comment::class, 'user_id');
}

}
