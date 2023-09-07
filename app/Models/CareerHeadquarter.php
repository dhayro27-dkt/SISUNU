<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerHeadquarter extends Model
{
    use HasFactory;

    protected $table = 'career_headquarter';

    protected $fillable = ['career_id', 'headquarter_id', 'code', 'minimum_score', 'order', 'state'];
}
