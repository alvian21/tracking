<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    protected $fillable = [
        'surat_jalan_id',
        'scanned_by',
        'event_time',
        'lat',
        'lng',
        'accuracy_m',
        'ip_address',
        'network_type',
        'geo_provider',
        'is_fake_gps_suspected',
        'suspicion_reason',
        'ip_lat',
        'ip_lng',
        'distance_km',
        'city'
    ];

    public function suratJalan()
    {
        return $this->belongsTo(SuratJalan::class);
    }

    public function scanner()
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }
}
