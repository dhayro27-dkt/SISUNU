<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class LoginLog extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'user_id',
        'username',
        'ip_address',
        'user_agent',
        'login_at',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
