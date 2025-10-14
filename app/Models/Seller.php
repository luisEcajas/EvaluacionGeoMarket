<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    // Un vendedor pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un vendedor puede tener muchas imágenes 
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    // Un vendedor puede tener muchas publicaciones
    public function publications()
    {
        return $this->hasMany(Publication::class, 'seller_id');
    }
}
