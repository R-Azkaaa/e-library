<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'book_code','title','author','isbn','year',
        'category_id','shelf_id','stock','cover_path','description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Scope pencarian
    public function scopeSearch($q, $term)
    {
        if ($term) {
            $q->where(function($sub) use ($term) {
                $sub->where('book_code', 'like', "%$term%")
                    ->orWhere('title', 'like', "%$term%")
                    ->orWhere('author', 'like', "%$term%")
                    ->orWhere('isbn', 'like', "%$term%");
            });
        }
        return $q;
    }


    public function scopeCategory($q, $categoryId)
    {
        if ($categoryId) {
            $q->where('category_id', $categoryId);
        }
        return $q;
    }
}
