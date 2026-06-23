<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\models\Template;
class TemplateUsage extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'template_id',
        'user_id',
        'portfolio_id',
        'used_at'
    ];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
