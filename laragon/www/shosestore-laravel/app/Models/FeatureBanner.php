<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeatureBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner_type',
        'subtitle',
        'title',
        'discount_text',
        'button_text',
        'button_link',
        'image',
        'status',
    ];
}