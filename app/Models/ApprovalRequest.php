<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    protected $table = 'approval_requests';
     protected $fillable = [
        'user_id',
        'title',
        'status',
        'action_by',
        'action_at'
    ];
}
