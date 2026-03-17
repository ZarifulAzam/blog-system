<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    // ✅ Tag belongs to many posts
    // One tag can belong to many posts
    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}
