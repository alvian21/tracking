<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratJalanCode extends Model
{
    protected $fillable = [
        'surat_jalan_id',
        'code_type',
        'code_value',
        'payload_hash',
        'generated_by',
        'generated_at'
    ];

    public function suratJalan()
    {
        return $this->belongsTo(SuratJalan::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
