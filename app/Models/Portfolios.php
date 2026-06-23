<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Template;
use App\Models\PortfolioProject;
use App\Models\PortfolioSkill;



class Portfolios extends Model
{
    use HasFactory;
    protected $table = 'portfolios';

    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'slug',
        'job_title',
        'about',
        'photo',
        'email',
        'phone',
        'location',
        'is_published',
        'published_at',
        'views',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
