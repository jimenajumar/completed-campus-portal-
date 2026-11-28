<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationId extends Model
{
    protected $primaryKey = 'registration_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'registration_id',
        'account_type',
        'user_id',
        'claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'claimed_at' => 'datetime',
        ];
    }
}
