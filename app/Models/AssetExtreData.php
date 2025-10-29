<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetExtreData extends Model
{
    protected $table = "assets_extra";
    protected $fillable = [
        'asset_id', 'created_by', 'year', 'extra', 'remove'
    ];


    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'id')->where('year',session()->get('assets_year'));
    }
}
