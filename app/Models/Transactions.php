<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transactions extends Model
{
    //
    use HasFactory;

    // Allow mass assignment of these fields
    protected $fillable = [
        'user_id',
        'group_id',        // nullable for personal wallet-only txns
        'type',            // e.g., 'pay_in', 'pay_out'
        'amount',
        'description',
    ];

    // A transaction belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A transaction may belong to a group
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}

