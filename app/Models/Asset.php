<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name',
        'purchase_date',
        'supported_date',
        'amount',
        'description',
        'created_by',
    ];

    public function details(){
        return $this->hasOne(AssetExtreData::class , 'asset_id')->where('year',session()->get('assets_year'));
    }

}
