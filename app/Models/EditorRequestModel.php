<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class EditorRequestModel extends Model
{
    protected $table = 'editor_requests';
    protected $fillable = [
        'user_id',
        'reason',
        'portfolio_link',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    /**
     * User yang mengajukan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin yang melakukan review.
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
