<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratJalanItem extends Model
{
    protected $fillable = [
        'surat_jalan_id',
        'item_name',
        'qty',
        'uom',
        'notes'
    ];

    public function suratJalan()
    {
        return $this->belongsTo(SuratJalan::class);
    }
}
