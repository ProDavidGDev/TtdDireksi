<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleChange extends Model
{
    protected $fillable = ['user_id','old_role','new_role','changed_by'];
}
