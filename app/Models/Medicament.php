<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_commercial',
        'forme',
        'quantite_stock',
        'date_peremption',
        'categorie_id',
        'fournisseur_id',
    ];
    public function categorie()
{
    return $this->belongsTo(Categorie::class);
}

public function fournisseur()
{
    return $this->belongsTo(Fournisseur::class);
}
    protected $casts = [
        'date_peremption' => 'date',
        'quantite_stock' => 'integer',
    ];
    
}