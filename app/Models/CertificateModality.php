<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateModality extends Model
{
    use HasFactory;

    protected $fillable = [
        'signature_president',
        'signature_member_one',
        'signature_member_two',
        'graduation_year_first',
        'date_expiry_first',
        'graduation_year_second',
        'date_expiry_second',
        'reservation_certificate_id',
        'entrance_certificate_id',
        'convocatory_modality_id',
    ];

    public function entrance_certificate(){
        return $this->belongsTo(EntranceCertificate::class);
    }

    public function reservation_certificate()
    {
        return $this->belongsTo(EntranceCertificate::class, 'reservation_certificate_id', 'id');
    }
}
