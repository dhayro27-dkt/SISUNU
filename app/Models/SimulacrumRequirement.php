<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SimulacrumRequirement extends Model
{
    use HasFactory;

    protected $fillable = ['simulacrum_id', 'requirement_id', 'required_registration', 'mandatory'];
}
