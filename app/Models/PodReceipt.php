<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PodReceipt extends Model
{
    protected $fillable = [
        'surat_jalan_id',
        'uploaded_by',
        'receiver_name',
        'received_at',
        'photo_url',
        'notes'
    ];

    public function suratJalan()
    {
        return $this->belongsTo(SuratJalan::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
