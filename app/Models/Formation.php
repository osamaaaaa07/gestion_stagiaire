<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = ['name', 'description'];

    public function stagiaires()
    {
        return $this->hasMany(Stagiaire::class);
    }
}
