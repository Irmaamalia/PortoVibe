<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Template;
class TemplateCategory extends Model
{
     protected $table = 'template_categories';

    protected $fillable = [
        'name',
        'slug'
    ];

   
    public function templates()
    {
        return $this->hasMany(Template::class, 'category_id');
    }
     
}
