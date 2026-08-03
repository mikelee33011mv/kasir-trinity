<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetOtp extends Model
{
    protected $fillable = [
        'id_user',
        'otp',
        'attempts',
        'expires_at',
        'used_at'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
}
