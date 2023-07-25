<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class BulkUpload extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['file_path', 'total_data', 'total_errors', 'state', 'convocatory_id', 'user_id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function convocatory(){
        return $this->belongsTo(Convocatory::class);
    }
}
