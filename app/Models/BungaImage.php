<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BungaImage extends Model
{
    protected $fillable = ['bunga_id', 'image_path'];

    public function bunga()
    {
        return $this->belongsTo(Bunga::class, 'bunga_id', 'bunga_id');
    }
}
