<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'member_id', 'name', 'email', 'phone', 'address', 'membership_date', 'status'
    ];

    protected $casts = [
        'membership_date' => 'date',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function getTotalFinesAttribute()
    {
        return $this->fines()->where('paid', false)->sum('amount');
    }
}