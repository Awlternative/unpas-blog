<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'blog_posts'; //karena nama tabel dalam databasenya adalah blog_posts
    protected $fillable = ['title', 'author', 'slug', 'body'];  
}
?>