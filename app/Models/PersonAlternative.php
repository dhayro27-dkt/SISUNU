<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonAlternative extends Model
{
    use HasFactory;

    protected $fillable = ['answer', 'alternative_id', 'person_id'];
}
