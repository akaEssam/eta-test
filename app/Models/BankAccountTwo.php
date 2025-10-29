<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccountTwo extends Model
{
    protected $table = 'bank_accounts_two';
    protected $fillable = [
        'holder_name',
        'bank_name',
        'account_number',
        'opening_balance',
        'contact_number',
        'bank_address',
        'created_by',
        'branch_id'
    ];


    public function branchs()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->when(\Auth::user()->lang == 'ar', function ($query) {
            return $query->select('id', 'name_ar as name');
        }, function ($query) {
            return $query->select('id', 'name');
        });
    }
}
