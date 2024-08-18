<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'date',
        'url',
        'total_download',
    ];

    public static function types()
    {
        return [
            'kinerja' => 'Laporan Kinerja',
            'audit' => 'Laporan Audit Keuangan',
            'penerimaan' => 'Laporan Penerimaan',
            'distribusi' => 'Laporan Pendistribusian',
        ];
    }

}
