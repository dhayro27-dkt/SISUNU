<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModalityEnrollmentMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'modality_id',
        'presentation',
        'closing',
        'enrollment_form',
        'prospect',
        'sketch',
        'type'
    ];
}
