<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\portfolios;
class PortfolioProject extends Model
{
     protected $fillable = [
        'portfolio_id',
        'title',
        'description',
        'image',
        'url'
    ];

    public function portfolio()
    {
        return $this->belongsTo(Portfolios::class);
    }
}
