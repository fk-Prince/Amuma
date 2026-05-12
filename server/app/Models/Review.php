<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{

    protected $primaryKey = 'review_id';
    protected $fillable = [
        'user_id',
        'branch_id',
        'rate',
        'description',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }


    public function branches()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
}
