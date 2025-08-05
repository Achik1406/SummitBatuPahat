<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'summary',
        'overview',
        'beds',
        'occupancy',
        'size',
        'detail',
        'image' // if you plan to upload images too
    ];
}
