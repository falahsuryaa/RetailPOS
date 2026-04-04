<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number', 'supplier_id', 'user_id', 'status',
        'total_amount', 'order_date', 'expected_date',
        'received_date', 'notes'
    ];

    protected $casts = [
        'order_date'    => 'date',
        'expected_date' => 'date',
        'received_date' => 'date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public static function generatePoNumber()
    {
        $latest = self::latest()->first();
        $number = $latest ? intval(substr($latest->po_number, -4)) + 1 : 1;
        return 'PO-' . date('Ym') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}