<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planete extends Model
{
    // les champs qu'on a le droit de remplir avec create()
    protected $fillable = ['nom', 'description'];

    // on ne renvoie pas les dates dans le json de l'api
    protected $hidden = ['created_at', 'updated_at'];

    // une planete a plusieurs pnj (1,n)
    public function pnjs()
    {
        return $this->hasMany(Pnj::class);
    }
}
