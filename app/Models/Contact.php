<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // Les colonnes qui peuvent être assignées en masse
    protected $fillable = [
        'name',
        'address',
        'email',
        'telephone'
    ];
}

