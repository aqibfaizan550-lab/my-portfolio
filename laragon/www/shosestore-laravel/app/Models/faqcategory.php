<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\faq;
class FaqCategory extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Get all FAQs for this category.
     */
    public function faqs()
    {
        return $this->hasMany(faq::class, 'faq_category', 'id');
    }
}