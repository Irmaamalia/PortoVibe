<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\portfolios;
class PortfolioSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'portfolio_id',
        'section_name',
        'content'
    ];

    // RELASI
    public function portfolio()
    {
        return $this->belongsTo(Portfolios::class);
    }
}
