<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable = ['nom', 'contact', 'telephone', 'email'];

    public function medicaments()
    {
        return $this->hasMany(Medicament::class);
    }
}