<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['plant_id', 'user_id', 'quantity', 'total_price'];

    public function plant() {
        return $this->belongsTo(Plant::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}