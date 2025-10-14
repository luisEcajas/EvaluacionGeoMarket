<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicationUser extends Model
{
    use HasFactory;

    protected $table = 'publications_users'; // nombre exacto de la tabla pivote

    // Un registro pivote pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un registro pivote pertenece a una publicación
    public function publication()
    {
        return $this->belongsTo(Publication::class, 'publication_id');
    }
}
