<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    use HasFactory, HasSlug;
    protected $table = "services";
    protected $fillable = [
    'title', 'contents', 'images', 'brief'
    ];
}
