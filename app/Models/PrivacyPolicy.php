<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivacyPolicy extends Model
{
    use HasFactory, HasSlug;
     protected $fillable = ['content'];
    protected $table = "privacy_policies";

    protected function slugSource(): ?string
    {
        return null;
    }
}
