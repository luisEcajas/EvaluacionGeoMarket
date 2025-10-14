<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Un usuario pertenece a un rol
    public function role()
    {
        return $this->belongsTo(Role::class, 'rol_id');
    }

    // Un usuario puede tener un vendedor asociado
    public function seller()
    {
        return $this->hasOne(Seller::class, 'user_id');
    }

    // Un usuario puede tener muchas imágenes (polimórfica)
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    // Un usuario puede hacer muchos comentarios
    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }

    // Un usuario puede hacer muchas quejas
    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'user_id');
    }

    // Muchos a muchos con publicaciones (pivot)
    public function publications()
    {
        return $this->belongsToMany(Publication::class, 'publications_users', 'user_id', 'publication_id');
    }

    // Un usuario puede tener muchos mensajes en el chat
    public function chatSupport()
    {
        return $this->hasMany(ChatSupport::class, 'user_id');
    }
}
