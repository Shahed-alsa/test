<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Book;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'age',
        'email',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

}
