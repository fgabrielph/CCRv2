<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ccr2Admin extends Model
{
    protected $connection = 'app';

    protected $table = 'ccr2_admins';

    protected $primaryKey = 'USERID';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'USERID',
    ];
}
