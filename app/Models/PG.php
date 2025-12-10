<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PG extends Model
{
    use HasFactory;

    protected $table = 'pgs'; // <- Add this line if your table is 'pgs'
    
    protected $fillable = [
        'name',
        'address',
        'city',
        'owner_name',
        'owner_phone'
    ];
}
