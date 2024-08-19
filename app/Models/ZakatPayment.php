<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZakatPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'zakat_type_id',
        'person_title',
        'name',
        'email',
        'phone',
        'amount',
        'bank_id',
        'proof',
        'status',
        'remarks',
    ];

    public static function statuses()
    {
        return [
            'pending' => 'Pending',
            'completed' => 'Berhasil',
            'cancelled' => 'Dibatalkan',
        ];
    }

    public static function personTitles()
    {
        return [
            'bpk' => 'Bapak',
            'ibu' => 'Ibu',
        ];
    }

    public function bank()
    {
        return $this->belongsTo(BankList::class, 'bank_id');
    }

    public function zakatTypes()
    {
        return $this->belongsTo(ZakatType::class, 'zakat_type_id');
    }

}
