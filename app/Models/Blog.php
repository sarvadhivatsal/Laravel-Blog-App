<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $table='blogs';
    protected $fillable=['register_id','title','content','image'];

    public function user()
    {
        return $this->belongsTo(Register::class, 'register_id');
    }
    public function comments()
{
    return $this->hasMany(Comment::class);
}

}
