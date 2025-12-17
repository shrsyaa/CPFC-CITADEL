<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MFASetting extends Model
{
    protected $table = 'mfa_settings';

    protected $fillable = [
        'user_id',
        'method',
        'secret',
        'phone_number',
        'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
