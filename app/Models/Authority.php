<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Authority extends Model
{
    use HasFactory;

    protected $fillable = ['dni', 'fullname', 'cellphone', 'charge', 'job_description', 'number_resolution', 'resolution', 'state'];

    protected $appends = ['charge_value', 'url_resolution'];

    public function getUrlResolutionAttribute(){
        if(isset($this->attributes['resolution'])) {
            $path = route('authority.pdf', [$this->attributes['id']]);
            return $path;
        }
        return '';
    }

    public function getChargeValueAttribute(){
        if($this->attributes['charge'] === 'director') return 'Director';
        if($this->attributes['charge'] === 'president') return 'Presidente CCA.';
        if($this->attributes['charge'] === 'member_one') return 'Primer Miembro CCA.';
        if($this->attributes['charge'] === 'member_two') return 'Segundo Miembro CCA.';
    }
}
