<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $connection = 'prd';

    protected $table = 'prd.ZPR_USERS';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    protected $hidden = [
        'PWD',
        'password',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return bcrypt(strtoupper((string) $this->PWD));
    }
}
