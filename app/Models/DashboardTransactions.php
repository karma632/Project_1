<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardTransactions extends Model
{
   protected $fillable = [
        'user_id',
        'reference',
        'status',
        'amount',
        'gateway',
        'description',
        'email',
    ];

    public function Dashboardtransactions()
    {
        return $this->hasMany(DashboardTransactions::class);
    }

}
