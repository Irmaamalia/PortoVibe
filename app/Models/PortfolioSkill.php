<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\portfolios;
class PortfolioSkill extends Model
{
     protected $fillable = [
        'portfolio_id',
        'skill_name',
        'skill_level'
    ];

    public function portfolio()
    {
        return $this->belongsTo(Portfolios::class);
    }
}
