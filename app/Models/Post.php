<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id', // ✅ Added!
        'title',
        'content',
        'image',
    ];

    // ✅ Post belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Post belongs to a Category
    // One post has ONE category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ✅ Post belongs to many Tags
    // One post can have MANY tags
    // This uses post_tag pivot table automatically!
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
