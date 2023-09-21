<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReniecConsultation extends Model
{
    use HasFactory;

    protected $fillable = ['dni', 'first_surname', 'second_surname', 'name'];
}
