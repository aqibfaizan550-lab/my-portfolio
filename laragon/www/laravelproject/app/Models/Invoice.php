<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function payment(){
        return $this->hasOne(Payment::class, 'invoice_id', 'id');
    }

    public function invoice_detail(){
        return $this->hasMany(InvoiceDetail::class, 'invoice_id', 'id');
    }
    
}

