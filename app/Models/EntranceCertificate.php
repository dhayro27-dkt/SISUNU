<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntranceCertificate extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'content', 'color_signature', 'background_image', 'stamp_image', 'position_signature', 'position_init', 'state'];

    protected $appends = ['stamp_image_url', 'background_image_url', 'report_constancy_preview'];

    public function getReportConstancyPreviewAttribute()
    {
        return route('report.constancy.preview', [$this->id]);
    }

    public function getBackgroundImageUrlAttribute()
    {
        return route('entrance_certificate.show-image', [$this->id, 1]);
    }

    public function getStampImageUrlAttribute()
    {
        return route('entrance_certificate.show-image', [$this->id, 0]);
    }

}
