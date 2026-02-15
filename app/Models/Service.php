<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'description'];
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function dossiers()
    {
        return $this->hasMany(Dossier::class);
    }
}
