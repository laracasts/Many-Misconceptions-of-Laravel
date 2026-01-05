<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'total_cents',
    ];

    protected $casts = [
        'total_cents' => MoneyCast::class,
    ];
}
