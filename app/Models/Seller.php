<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model {
    protected $guarded = [];
    protected $casts = ['stock_updated_at' => 'datetime', 'lat' => 'float', 'lng' => 'float'];
}
