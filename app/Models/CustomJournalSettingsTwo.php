<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomJournalSettingsTwo extends Model
{
    use HasFactory;
    protected $table = "custom_journal_settings_two";
    protected $fillable = ['added_by', 'user_id', 'from', 'count', 'branch_id', 'status'];
    protected $casts = [
        'added_by' => 'int',
        'user_id' => 'int',
        'from' => 'string',
        'count' => 'int',
        'branch_id' => 'int',
        'status' => 'boolean'
    ];

    public function users()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo('App\Models\User', 'added_by');
    }

    public function branchs()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->when(\Auth::user()->lang == 'ar', function ($query) {
            return $query->select('id', 'name_ar as name');
        }, function ($query) {
            return $query->select('id', 'name');
        });
    }
}
