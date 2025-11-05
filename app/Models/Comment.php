<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'comment';

    // Relationship many to one
    public function image()
    {
        return $this->belongsTo(Image::class, 'image_id');
    }

    // Relationship many to one
    public function user()
    {
        return $this
            ->belongsTo(User::class, 'users_id')
            // Valor por defecto si user_id es nulo o no existe:
            ->withDefault(['nickname' => 'Usuario desconocido']);
    }
}
