<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'image';

    // Relationship one to many
    public function comments()
    {
        return $this->hasMany('App\Models\Comment')->orderBy('id', 'desc');
    }

    // Relationship one to many
    public function likes()
    {
        return $this->hasMany('App\Models\Like');
    }

    // Relationship many to one
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'users_id');
    }
}
