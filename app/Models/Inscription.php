<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $table = 'inscriptions';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'formation_id',
    ];

    protected $casts = [
        'formation_id' => 'integer',
    ];

    // Relation avec formation
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }
}