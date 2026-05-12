<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $primaryKey = 'category_id';
    protected $fillable = [
        'branch_id',
        'category_name',

    ];
    public $timestamps = false;

    public function branches()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id', 'category_id');
    }
}
