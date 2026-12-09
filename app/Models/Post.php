<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Post extends Model
{
    protected $table = 'posts';
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'content',
        'image',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
