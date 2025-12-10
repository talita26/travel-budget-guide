<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'location',
        'category_id',
        'estimated_cost',
        'description',
        'image'
    ];
}
