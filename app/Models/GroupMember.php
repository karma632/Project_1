<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMember extends Model
{
    protected $fillable = ['group_id', 'user_id', 'role'];

    // Define the relationship with the group
    public function group()
    {
         return $this->belongsTo(Group::class, 'group_id');
        //return $this->hasMany(GroupMember::class, 'group_id');
        // return $this->belongsTo(User::class, 'user_id');
    }

    // Define the relationship with the user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
