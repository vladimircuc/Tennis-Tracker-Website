<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TennisMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'played_on','opponent','scoreline','result',
        'surface','location','duration_min','notes','user_id',
    ];

    protected $casts = [
        'played_on' => 'date',
    ];
}
