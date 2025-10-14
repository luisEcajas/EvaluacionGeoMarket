<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    // Una publicación pertenece a un vendedor
    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }

    // Una publicación pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Una publicación puede tener muchos comentarios
    public function comments()
    {
        return $this->hasMany(Comment::class, 'publication_id');
    }

    // Una publicación puede tener muchas quejas
    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'publication_id');
    }

    // Muchos usuarios pueden estar relacionados con publicaciones
    public function users()
    {
        return $this->belongsToMany(User::class, 'publications_users', 'publication_id', 'user_id');
    }
}
