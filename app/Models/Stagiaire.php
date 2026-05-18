<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stagiaire extends Model
{
    protected $fillable = ['nom', 'prenom', 'age', 'formation_id'];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }
}

