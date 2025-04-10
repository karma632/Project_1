<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardWallet extends Model
{
    //
    protected $table = 'dashboardwallets';
    protected $fillable = ['user_id', 'balance'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
