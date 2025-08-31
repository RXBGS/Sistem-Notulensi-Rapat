<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Images extends Model
{
    use HasFactory;
    protected $fillable = ['minute_id', 'image'];

    public function minute()
    {
        return $this->belongsTo(Images::class);
    }
}
