<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name'];

    public function stagiaires()
    {
        return $this->belongsToMany(Stagiaire::class);
    }
}
