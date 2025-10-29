<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalItemTwo extends Model
{
    protected $table =  'journal_items_two';
    protected $fillable = [
        'journal',
        'account',
        'debit',
        'credit',
    ];

    public function accounts()
    {
        return $this->hasOne('App\Models\ChartOfAccountTwo', 'id', 'account');
    }
}
