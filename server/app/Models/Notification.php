<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    //
    protected $primaryKey = 'notification_id';
    protected $fillable = [
        'to_user_id',
        'from_user_id',
        'branch_id',
        'message_type',
        'message',
        'has_read',
    ];

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id', 'user_id');
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id', 'user_id');
    }

    public function branches()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
}
