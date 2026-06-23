<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Template;
class TemplatePreview extends Model
{
    protected $fillable = [
        'template_id',
        'preview_file'
    ];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
