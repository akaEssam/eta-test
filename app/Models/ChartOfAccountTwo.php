<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccountTwo extends Model
{
    protected $table = 'chart_of_accounts_two';
    protected $fillable = [
        'name',
        'code',
        'type',
        'sub_type',
        'is_enabled',
        'description',
        'created_by',
        'child_sub_type'
    ];

    public function types()
    {
        return $this->hasOne('App\Models\ChartOfAccountTypeTwo', 'id', 'type');
    }

    public function accounts()
    {
        return $this->hasOne('App\Models\JournalItemTwo', 'account', 'id');
    }

    public function balance()
    {
        $journalItem         = JournalItemTwo::select(\DB::raw('sum(credit) as totalCredit'), \DB::raw('sum(debit) as totalDebit'), \DB::raw('sum(credit) - sum(debit) as netAmount'))->where('account', $this->id);
        $journalItem         = $journalItem->first();
        $data['totalCredit'] = $journalItem->totalCredit;
        $data['totalDebit']  = $journalItem->totalDebit;
        $data['netAmount']   = $journalItem->netAmount;

        return $data;
    }

    public function subType()
    {
        return $this->hasOne('App\Models\ChartOfAccountSubTypeTwo', 'id', 'sub_type');
    }

    public function chieldSubType()
    {
        return $this->hasOne('App\Models\ChartOfAccountLatestSubTypeTwo', 'id', 'child_sub_type');
    }
}
