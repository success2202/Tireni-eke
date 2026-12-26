<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory, HasSlug;


    protected $fillable = [
        'name', 'image', 'content'
    ];

    protected function slugSource(): ?string
    {
        return 'name';
    }
}
