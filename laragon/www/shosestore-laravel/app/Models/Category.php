<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'slug'];
    
    // app/Models/Category.php

    // app/Models/Category.php

    public function posts()
    {
        return $this->hasMany(post::class);
    }    
}
