<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stagiaire extends Model
{
    protected $fillable = ['nom','prenom','age'];

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }
}

