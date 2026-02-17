<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'code',
        'user',
        'phone',
        'tech',
        'problem',
        'price',
        'garansi',
        'date',
        'status',
        'payment',
        'complain',
    ];

    protected $casts = [
        'date'     => 'date',
        'price'    => 'integer',
        'complain' => 'boolean',
    ];
}
