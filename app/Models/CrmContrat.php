<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrmContrat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'crm_contrats';

    protected $fillable = [
        'numero_fiche',
        'candidat',
        'destination',
        'type_visa',
        'montant_total',
        'avance_versee',
        'reste_a_payer',
        'reliquat',
        'mode_paiement',
        'montant_lettres',
        'nom_conseiller',
        'lieu_contrat',
        'date_contrat',
        'observations',
        'statut',
        'user_id', // ✅ AJOUT DU CHAMP user_id - MANQUANT DANS L'ORIGINAL
    ];

    protected $casts = [
        'date_contrat' => 'date',
        'montant_total' => 'decimal:2',
        'avance_versee' => 'decimal:2',
        'reste_a_payer' => 'decimal:2',
        'reliquat' => 'decimal:2',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    
    /**
     * ✅ NOUVELLE RELATION : Un contrat appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
    
    /**
     * ✅ NOUVELLE RELATION : Un contrat peut avoir plusieurs fiches
     */
    public function fiches()
    {
        return $this->hasMany(\App\Models\CRMFiche::class, 'contrat_id');
    }
}