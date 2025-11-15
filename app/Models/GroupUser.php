<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class GroupUser extends Pivot
{

    protected $table = 'group_users';
    protected $fillable = [
        'group_id',
        'user_id',
    ];
}
