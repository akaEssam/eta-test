<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntryTwo extends Model
{
    protected $table = 'journal_entries_two';
    protected $fillable = [
        'date',
        'reference',
        'description',
        'journal_id',
        'created_by',
        'branch_id',
        'status',
        'auto_ref_id',
        'company_id',
        'open_entry',
        'journal_type'
    ];


    public function accounts()
    {
        return $this->hasmany('App\Models\JournalItemTwo', 'journal', 'id');
    }

    public function totalCredit()
    {
        $total = 0;
        foreach ($this->accounts as $account) {
            $total += $account->credit;
        }

        return $total;
    }

    public function totalDebit()
    {
        $total = 0;
        foreach ($this->accounts as $account) {
            $total += $account->debit;
        }

        return $total;
    }

    public function branchs()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->when(\Auth::user()->lang == 'ar', function ($query) {
            return $query->select('id', 'name_ar as name');
        }, function ($query) {
            return $query->select('id', 'name');
        });
    }

    function company()
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }
}
