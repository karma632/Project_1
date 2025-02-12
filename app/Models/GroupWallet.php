<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupWallet extends Model
{
    protected $fillable = ['group_id', 'balance', 'currency'];
    
    // Define the relationship with the group
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
