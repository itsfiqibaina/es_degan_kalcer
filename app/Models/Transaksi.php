<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'kode_transaksi',
        'id_menu',
        'menu',
        'total_harga',
        'metode_pembayaran',
        'dana_reference_no',
        'dana_partner_reference_no',
        'dana_payment_status',
        'dana_expired_at',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'menu' => 'array',
        'tanggal' => 'datetime',
        'dana_expired_at' => 'datetime',
        'total_harga' => 'integer',
    ];

    public function menuData(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'id_menu');
    }
}