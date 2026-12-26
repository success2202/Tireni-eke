<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = ['image', 'contents', 'galleries', 'title', 'views', 'posted_by', 'status'];
    protected $table = 'abouts';
}
