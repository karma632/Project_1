<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{

    protected $fillable = ['group_name', 'admin_id', 'created_by', 'duration_days', 'description', 'contribution_frequency', 'contribution_amount', 'total_amount'];

    // Define the relationship with users
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Define the relationship with group members
    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    // Define the relationship with the wallet
    public function wallet()
    {
        return $this->hasOne(GroupWallet::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transactions::class);
    }

    public function joinRequests()
    {
        return $this->hasMany(GroupJoinRequest::class);
    }



}
