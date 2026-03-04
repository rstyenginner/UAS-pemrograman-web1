<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class modeldata extends Model
{
    use HasFactory;
    protected $primaryKey = "id";
    protected $table = "modeldata";
    protected $fillable = [
        'id_users','nama', 'email', 'no_hp','username','password','level','is_active'
    ];
}

