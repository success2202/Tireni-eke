<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory, HasSlug;

    protected $table = 'sliders';
    protected $fillable = ['title', 'image', 'content', 'status', 'align', 'links', 'color', 'border_color'];

}
