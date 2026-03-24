<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'isbn', 'title', 'author', 'category_id', 'quantity', 
        'available_quantity', 'publisher', 'publication_year', 'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function updateAvailability()
    {
        $borrowedCount = $this->loans()
            ->whereIn('status', ['borrowed', 'overdue'])
            ->count();
        
        $this->available_quantity = $this->quantity - $borrowedCount;
        $this->save();
    }
}
