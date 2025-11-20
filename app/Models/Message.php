<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'content',
        'user_id',
    ];

    // relacion inversa de muchos a uno
    // muchos mensajes pertenecen a un usuario
    public function user(){
        return $this->belongsTo(User::class);
    }
}
