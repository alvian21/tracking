<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratJalan extends Model
{
    protected $fillable = [
        'sj_number',
        'status',
        'origin_address',
        'destination_address',
        'created_by'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->sj_number)) {
                $model->sj_number = 'SJ-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            }
        });
    }

    public function items()
    {
        return $this->hasMany(SuratJalanItem::class);
    }

    public function code()
    {
        return $this->hasOne(SuratJalanCode::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function events()
    {
        return $this->hasMany(TrackingEvent::class);
    }

    public function pod()
    {
        return $this->hasOne(PodReceipt::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
