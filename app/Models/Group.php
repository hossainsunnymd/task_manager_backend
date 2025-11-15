<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'name',
        'created_by',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'group_users', 'group_id', 'user_id');

    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
