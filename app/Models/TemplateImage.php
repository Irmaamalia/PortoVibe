<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Template;
class TemplateImage extends Model
{
    protected $fillable = [
        'template_id',
        'image'
    ];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
