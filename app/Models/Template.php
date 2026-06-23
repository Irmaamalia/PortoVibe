<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\models\TemplateCategory;
use App\models\TemplateImage;
use App\models\TemplatePreview;
use App\models\TemplatePurchase;
use App\models\TemplateUsage;
use App\models\User;

class Template extends Model
{
    protected $fillable = [
        'editor_id',
        'category_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'template_file',
        'template_path',
        'extract_path',
        'demo_url',
        'type',
        'total_usage'
    ];

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function category()
    {
        return $this->belongsTo(TemplateCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(TemplateImage::class);
    }

    public function previews()
    {
        return $this->hasMany(TemplatePreview::class);
    }

    public function usages()
    {
        return $this->hasMany(TemplateUsage::class);
    }
    
}
