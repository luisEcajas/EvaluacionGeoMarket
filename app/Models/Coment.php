<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // Un comentario pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un comentario pertenece a una publicación
    public function publication()
    {
        return $this->belongsTo(Publication::class, 'publication_id');
    }
}
