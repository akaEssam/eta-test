<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPapers extends Model
{
    protected $table = "customer_papers";
    protected $fillable = [
        'name',
        'amount',
        'description',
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
