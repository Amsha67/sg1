<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pnj extends Model
{
    protected $fillable = ['nom', 'x', 'y', 'planete_id'];

    // planete_id ne sert a rien dans le json : le pnj est deja dans sa planete
    protected $hidden = ['planete_id', 'created_at', 'updated_at'];

    // un pnj est sur une seule planete (1,1)
    public function planete()
    {
        return $this->belongsTo(Planete::class);
    }
}
