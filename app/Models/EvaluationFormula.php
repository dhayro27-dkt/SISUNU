<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationFormula extends Model
{
    use HasFactory;

    protected $fillable = ['formula', 'tie_variable', 'description', 'state'];
}
